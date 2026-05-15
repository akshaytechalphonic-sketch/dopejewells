<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasFileUploads
{
    /**
     * Handle file upload and return the stored path.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory
     * @param string|null $oldPath
     * @return string
     */
    public function uploadFile($file, $directory, $oldPath = null)
    {
        if ($oldPath) {
            $this->deleteFile($oldPath);
        }

        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($directory, $filename, 'public');
    }

    /**
     * Delete a file from storage.
     *
     * @param string $path
     * @return void
     */
    public function deleteFile($path)
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
