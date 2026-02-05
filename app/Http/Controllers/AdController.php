<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;

class AdController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,gif,webp|max:5120',
            'text' => 'required|string|max:5000',
            'url' => 'nullable|url|max:2048',
        ], [
            'image.required' => 'Please upload an image.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Allowed formats: jpeg, png, gif, webp.',
            'image.max' => 'Image must not exceed 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $file = $request->file('image');
        if (! $file || ! $file->isValid()) {
            return response()->json(['errors' => ['image' => ['Uploaded file is invalid or missing.']]], 422);
        }

        try {
            Storage::disk('public')->makeDirectory('ads');
        } catch (Throwable $e) {
            Log::warning('AdController: could not ensure ads directory', ['message' => $e->getMessage()]);
        }

        try {
            $path = $file->store('ads', 'public');
            $ad = Ad::create([
                'image_path' => $path,
                'text' => $request->input('text'),
                'url' => $request->input('url') ? trim($request->input('url')) : null,
            ]);
        } catch (Throwable $e) {
            Log::error('AdController store failed', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            $message = config('app.debug') ? $e->getMessage() : 'Server error while creating ad. Run migrations (php artisan migrate) and ensure storage is writable.';
            return response()->json(['message' => $message], 500);
        }

        $baseUrl = $this->getBackendBaseUrl($request);

        return response()->json([
            'id' => $ad->id,
            'image_url' => $ad->image_url,
            'text' => $ad->text,
            'index_html' => $this->buildIndexHtml($ad, $baseUrl),
            'scripts_js' => $this->buildScriptsJs($ad->id, $baseUrl),
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $ads = Ad::withCount(['clicks', 'impressions'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($ads->map(fn (Ad $ad) => [
            'id' => $ad->id,
            'image_url' => $ad->image_url,
            'text' => $ad->text,
            'url' => $ad->url,
            'created_at' => $ad->created_at->toIso8601String(),
            'impressions_count' => $ad->impressions_count,
            'clicks_count' => $ad->clicks_count,
        ]));
    }

    public function show(Ad $ad): JsonResponse
    {
        $ad->loadCount(['clicks', 'impressions']);
        return response()->json([
            'id' => $ad->id,
            'image_url' => $ad->image_url,
            'text' => $ad->text,
            'url' => $ad->url,
            'created_at' => $ad->created_at->toIso8601String(),
            'impressions_count' => $ad->impressions_count,
            'clicks_count' => $ad->clicks_count,
        ]);
    }

    public function code(Request $request, Ad $ad): JsonResponse
    {
        $baseUrl = $this->getBackendBaseUrl($request);
        return response()->json([
            'index_html' => $this->buildIndexHtml($ad, $baseUrl),
            'scripts_js' => $this->buildScriptsJs($ad->id, $baseUrl),
        ]);
    }

    /**
     * Serve scripts.js for an ad so embed code can load JS from host.
     */
    public function script(Request $request, Ad $ad): Response
    {
        $baseUrl = $this->getBackendBaseUrl($request);
        $js = $this->buildScriptsJs($ad->id, $baseUrl);

        return response($js, 200, [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }

    public function destroy(Ad $ad): JsonResponse
    {
        try {
            if ($ad->image_path && Storage::disk('public')->exists($ad->image_path)) {
                Storage::disk('public')->delete($ad->image_path);
            }
            $ad->delete();
            return response()->json(['ok' => true]);
        } catch (Throwable $e) {
            Log::error('AdController destroy failed', ['ad_id' => $ad->id, 'message' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to delete ad'], 500);
        }
    }

    public function track(Request $request, Ad $ad): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event' => 'required|in:click,impression',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ad->events()->create([
            'event_type' => $request->input('event'),
        ]);

        return response()->json(['ok' => true]);
    }

    /**
     * Base URL for trackUrl and image in embed code.
     * Prefer APP_URL (actual backend) to avoid internal host (e.g. nginx in Docker).
     */
    private function getBackendBaseUrl(Request $request): string
    {
        $url = config('app.url');
        if (! empty($url)) {
            return rtrim($url, '/');
        }
        return rtrim($request->getSchemeAndHttpHost(), '/');
    }

    private function buildIndexHtml(Ad $ad, string $baseUrl): string
    {
        $baseUrl = rtrim($baseUrl, '/');
        $trackUrl = $baseUrl . '/api/ads/' . $ad->id . '/track';
        $trackUrlEscaped = htmlspecialchars($trackUrl, ENT_QUOTES, 'UTF-8');
        $imageUrl = e($baseUrl . '/storage/' . $ad->image_path);
        $text = e($ad->text);

        $linkHref = $ad->url ? trim($ad->url) : '#';
        $linkHrefEscaped = htmlspecialchars($linkHref, ENT_QUOTES, 'UTF-8');
        $targetBlank = $ad->url ? ' target="_blank" rel="noopener"' : '';
        $adConfig = ['id' => $ad->id, 'trackUrl' => $trackUrl];
        if ($ad->url) {
            $adConfig['clickUrl'] = trim($ad->url);
        }
        $adConfigJson = json_encode($adConfig);

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Advertisement</title>
  <style>
    .ad-container {
      max-width: 400px;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      overflow: hidden;
      font-family: system-ui, sans-serif;
    }
    .ad-container a {
      text-decoration: none;
      color: inherit;
      display: block;
    }
    .ad-container img {
      width: 100%;
      height: auto;
      display: block;
      cursor: pointer;
    }
    .ad-container .ad-text {
      padding: 12px 16px;
      background: #fafafa;
      color: #333;
      font-size: 14px;
      line-height: 1.4;
    }
  </style>
</head>
<body>
  <div class="ad-container" id="ad-root">
    <a href="{$linkHrefEscaped}" id="ad-image-link" aria-label="Advertisement"{$targetBlank}>
      <img id="ad-image" src="{$imageUrl}" alt="">
      <span class="ad-text">{$text}</span>
    </a>
  </div>
  <script>
    window.AD_CONFIG = {$adConfigJson};
  </script>
  <script src="scripts.js"></script>
</body>
</html>
HTML;
    }

    private function buildScriptsJs(int $_adId, string $_baseUrl): string
    {
        return <<<'JS'
(function() {
  var config = window.AD_CONFIG || {};
  if (!config.trackUrl) return;

  function sendEvent(eventType) {
    if (typeof fetch !== "undefined") {
      fetch(config.trackUrl, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify({ event: eventType })
      }).catch(function() {});
    }
  }

  function trackImpression() {
    sendEvent("impression");
  }

  function trackClick(e) {
    e.preventDefault();
    sendEvent("click");
    if (config.clickUrl) {
      window.open(config.clickUrl, "_blank", "noopener");
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function() {
      trackImpression();
      var link = document.getElementById("ad-image-link");
      if (link) link.addEventListener("click", trackClick);
    });
  } else {
    trackImpression();
    var link = document.getElementById("ad-image-link");
    if (link) link.addEventListener("click", trackClick);
  }
})();
JS;
    }
}
