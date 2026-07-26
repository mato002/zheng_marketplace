<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ShareImageController extends Controller
{
    public function __invoke(): Response
    {
        $siteName = htmlspecialchars(Seo::siteName(), ENT_QUOTES | ENT_XML1);
        $description = htmlspecialchars(Str::limit(Seo::description(), 120), ENT_QUOTES | ENT_XML1);
        $logoUrl = Seo::organizationLogoUrl();

        $logoMarkup = $logoUrl
            ? '<image href="'.htmlspecialchars($logoUrl, ENT_QUOTES | ENT_XML1).'" x="80" y="120" width="140" height="140" preserveAspectRatio="xMidYMid meet"/>'
            : '';

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630" role="img" aria-label="{$siteName}">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0f172a"/>
      <stop offset="100%" stop-color="#1e293b"/>
    </linearGradient>
  </defs>
  <rect width="1200" height="630" fill="url(#bg)"/>
  <rect x="48" y="48" width="1104" height="534" rx="28" fill="#ffffff" fill-opacity="0.04" stroke="#ffffff" stroke-opacity="0.08"/>
  {$logoMarkup}
  <text x="260" y="190" fill="#ffffff" font-family="Arial, Helvetica, sans-serif" font-size="56" font-weight="700">{$siteName}</text>
  <text x="80" y="320" fill="#cbd5e1" font-family="Arial, Helvetica, sans-serif" font-size="30" font-weight="400">
    <tspan x="80" dy="0">{$description}</tspan>
  </text>
  <text x="80" y="560" fill="#f97316" font-family="Arial, Helvetica, sans-serif" font-size="24" font-weight="600">Verified crypto accounts · KYC · Digital services</text>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
