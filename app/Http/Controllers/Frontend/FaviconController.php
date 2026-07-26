<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FaviconController extends Controller
{
    public function __invoke(): BinaryFileResponse|RedirectResponse
    {
        $path = Setting::get('site_favicon');

        abort_unless(is_string($path) && $path !== '', 404);

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return redirect()->away($path);
        }

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Cache-Control' => 'public, max-age=3600, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
