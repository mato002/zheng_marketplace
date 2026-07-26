<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class RobotsController extends Controller
{
    public function __invoke()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /profile',
            'Disallow: /checkout',
            'Disallow: /pay/',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}
