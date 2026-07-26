<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class StoredUpload
{
    public static function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        return $disk->url($path).'?v='.$disk->lastModified($path);
    }

    public static function storeOrFail(
        UploadedFile $file,
        string $directory,
        string $field,
        string $disk = 'public'
    ): string {
        $path = $file->store($directory, $disk);

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            throw ValidationException::withMessages([
                $field => 'The file could not be saved. Check the storage directory permissions and try again.',
            ]);
        }

        return $path;
    }

    public static function delete(?string $path, string $disk = 'public'): void
    {
        if (
            ! $path
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
        ) {
            return;
        }

        $filesystem = Storage::disk($disk);

        if ($filesystem->exists($path) && ! $filesystem->delete($path)) {
            Log::warning('Stored file could not be deleted.', [
                'disk' => $disk,
                'path' => $path,
            ]);
        }
    }
}
