<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasImageUrl
{
    /**
     * Resolve the public URL for the model's image attribute.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/'.ltrim($this->image, '/'));
    }
}
