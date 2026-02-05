# Result – Summary for reviewers

Summary of implemented features and design choices so reviewers can quickly see scope and architecture. (Setup and requirements are in **README.md**.)

---

## Features implemented

### Core (assignment)

- **Create ad:** Form accepts **image** and **text**; submits to API; backend generates **index.html** and **scripts.js** and returns them.
- **index.html:** Renders the ad (image + text), includes inline config and a script tag for `scripts.js`.
- **scripts.js:** Sends **impression** on load and **click** when the ad is clicked; `POST /api/ads/{id}/track` with `event: "click" | "impression"`.
- **Dashboard:** Table of ads with counts (total ads, impressions, clicks) and recent ads. Implemented inside the **standalone Vue app** in `frontend/`, not Laravel Vite.

### Extra features

- **Optional link URL** on the ad: if set, click opens the URL in a new tab (tracking still fires).
- **Ad detail page** (`/ad/:id`): After create, redirect here. Shows **preview** in an iframe (interactive, tracking works) and an **embed code** panel with **Download index.html** / **Download scripts.js**. **JS source** choice: load `scripts.js` from this host (`GET /api/ads/{id}/scripts.js`) or download the file and host it yourself.
- **List Ad:** Full table with **View** (→ detail), **Download code** (both files), **Delete** (with confirm).
- **Delete ad:** From list or detail; deletes record, related events, and image file on disk.
- **Embed-friendly backend URL:** Generated code uses `APP_URL` for `trackUrl` and image URLs so it works behind Docker/nginx.
- **CORS:** Laravel + nginx so `/api/ads/{id}/track` works from cross-origin and from `file://` when using downloaded ad.
- **Storage:** Nginx serves `/storage/` from `storage/app/public/` (no symlink needed in Docker); path traversal blocked.
- **Admin UI:** Sidebar + top bar, shared CSS variables and admin styles, English only.

---

## Design and architecture

### Backend (Laravel)

- **Data:** `ads` (id, image_path, text, url, timestamps), `ad_events` (ad_id, event_type, created_at) with FK cascade delete.
- **API (REST):**
  - `GET /api/ads` – list with `impressions_count` / `clicks_count`.
  - `POST /api/ads` – create (multipart: image, text, url?), returns ad + generated HTML/JS.
  - `GET /api/ads/{ad}` – one ad (for detail page).
  - `GET /api/ads/{ad}/code` – generated index_html + scripts_js only.
  - `GET /api/ads/{ad}/scripts.js` – serve scripts.js for embed (load from host).
  - `DELETE /api/ads/{ad}` – delete ad, events, and image file.
  - `POST /api/ads/{ad}/track` – body `{ event: "click"|"impression" }`.
- **Embed code:** Built in controller from template; base URL from `APP_URL` so track and image URLs are correct in any environment.
- **Infra:** CORS in Laravel and nginx; nginx serves HTTP (port 80) for demo and handles `/api/` and `/storage/`.

### Frontend (Vue 3 + TypeScript + Vite)

- **Standalone SPA** in `frontend/` (base `/app/`), as required; no Laravel Vite.
- **Structure:**
  - **api/** – `client.ts` (getBase, apiGet, apiPostForm, apiDelete), `ads.ts` (fetchAds, fetchAd, fetchAdCode, createAd, deleteAd).
  - **types/ads.ts** – AdItem, AdCreateResult, AdCodeResult.
  - **composables/useAds.ts** – shared list state (ads, loading, error, stats, load) for Dashboard and List Ad.
  - **utils/download.ts** – trigger file download from string (for code export).
  - **styles/** – variables.css (tokens), admin-common.css (layout, table, buttons) imported globally.
  - **layouts/MasterLayout.vue** – sidebar + top bar; route name → page title.
  - **views/** – Dashboard, ListAd, CreateAd, AdDetail (preview iframe + code panel).
  - **components/AdCreator.vue** – create form only; on success, redirect to `/ad/:id`.
- **Routes:** `/` (Dashboard), `/list-ad`, `/create-ad`, `/ad/:id`.
- **Preview on detail:** Fetch code, inject `scripts.js` into HTML (replace script src with inline), set iframe `srcdoc` so preview runs and tracking works.

### Security and robustness

- **Storage:** Only `storage/app/public/` exposed via nginx; `..` and similar in path rejected.
- **API errors:** JSON responses and middleware so API always returns JSON on exception.
- **Validation:** Image type/size, text length, optional URL format on create; event type on track.
