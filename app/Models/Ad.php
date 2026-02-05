<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Ad extends Model
{
    protected $fillable = ['image_path', 'text', 'url'];

    /**
     * Public URL of the image (file on disk served via storage link).
     */
    public function getImageUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }

    public function events(): HasMany
    {
        return $this->hasMany(AdEvent::class);
    }

    public function clicks(): HasMany
    {
        return $this->events()->where('event_type', 'click');
    }

    public function impressions(): HasMany
    {
        return $this->events()->where('event_type', 'impression');
    }
}
