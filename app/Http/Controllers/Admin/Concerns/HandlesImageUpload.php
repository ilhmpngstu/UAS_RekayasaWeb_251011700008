<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Store an uploaded image in the public disk or keep the existing/default path.
     */
    protected function resolveUploadedImage(
        Request $request,
        string $directory,
        ?string $existingPath = null,
        string $inputName = 'image',
    ): ?string {
        if (! $request->hasFile($inputName)) {
            return $existingPath;
        }

        $this->deleteLocalImage($existingPath);

        return $request->file($inputName)->store($directory, 'public');
    }

    /**
     * Delete a locally stored image from the public disk if it is not an external URL.
     */
    protected function deleteLocalImage(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Generate a unique slug for the given model class.
     *
     * @param  class-string<Model>  $modelClass
     */
    protected function generateUniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($source);
        $slug = $baseSlug !== '' ? $baseSlug : 'item';
        $counter = 1;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
