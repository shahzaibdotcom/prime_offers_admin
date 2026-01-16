<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait UploadsImages
{
    /**
     * Upload an image and return its public URL.
     *
     * @param UploadedFile $file
     * @param string $folder
     * @return string
     */
    public function uploadImage(UploadedFile $file, string $folder = 'uploads'): string
    {
        $path = $file->store($folder, 'public');
        return Storage::url($path);
    }

    /**
     * Delete an old image if it exists in the public storage.
     *
     * @param string|null $url
     * @return void
     */
    public function deleteOldImage(?string $url): void
    {
        if (!$url)
            return;

        // Convert URL to path
        $path = str_replace(Storage::url(''), '', $url);
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
