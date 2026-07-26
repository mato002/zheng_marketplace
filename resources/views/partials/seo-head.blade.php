@php
    use App\Support\Seo;

    $pageTitle = trim($__env->yieldContent('title')) ?: null;
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: null;
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    $ogImageOverride = trim($__env->yieldContent('og_image')) ?: null;
    $robots = trim($__env->yieldContent('robots')) ?: Seo::robotsDefault();

    $fullTitle = Seo::pageTitle($pageTitle);
    $description = Seo::description($metaDescription);
    $canonical = Seo::canonical();
    $shareImage = Seo::shareImageMeta($ogImageOverride ?: null, $pageTitle);
    $siteName = Seo::siteName();
    $logoUrl = Seo::organizationLogoUrl();
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ Seo::keywords() }}">
<meta name="robots" content="{{ $robots }}">
<meta name="author" content="{{ $siteName }}">
<meta name="application-name" content="{{ $siteName }}">
<link rel="canonical" href="{{ $canonical }}">

@if($favicon = \App\Models\Setting::faviconUrl())
    <link rel="icon" href="{{ route('favicon') }}" type="{{ \App\Models\Setting::faviconMimeType() }}">
    <link rel="shortcut icon" href="{{ route('favicon') }}">
@endif
@if($logoUrl)
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">
@elseif($favicon)
    <link rel="apple-touch-icon" href="{{ route('favicon') }}">
@endif

<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : str_replace('-', '_', app()->getLocale()) }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $shareImage['url'] }}">
<meta property="og:image:secure_url" content="{{ str_starts_with($shareImage['url'], 'http://') ? preg_replace('#^http://#', 'https://', $shareImage['url']) : $shareImage['url'] }}">
<meta property="og:image:alt" content="{{ $shareImage['alt'] }}">
@if($shareImage['width'])
    <meta property="og:image:width" content="{{ $shareImage['width'] }}">
@endif
@if($shareImage['height'])
    <meta property="og:image:height" content="{{ $shareImage['height'] }}">
@endif
@if($shareImage['mime'])
    <meta property="og:image:type" content="{{ $shareImage['mime'] }}">
@endif

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $shareImage['url'] }}">
<meta name="twitter:image:alt" content="{{ $shareImage['alt'] }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/js/app.js'])

<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $siteName,
    'url' => url('/'),
    'logo' => $logoUrl,
    'description' => Seo::defaultDescription(),
    'email' => \App\Models\Setting::get('contact_email'),
    'sameAs' => collect(\App\Support\ContactChannels::configured())
        ->where('enabled', true)
        ->pluck('url')
        ->filter(fn ($url) => is_string($url) && str_starts_with($url, 'http'))
        ->values()
        ->all(),
], fn ($value) => $value !== null && $value !== '' && $value !== []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => $fullTitle,
    'description' => $description,
    'url' => $canonical,
    'inLanguage' => str_replace('_', '-', app()->getLocale()),
    'isPartOf' => [
        '@type' => 'WebSite',
        'name' => $siteName,
        'url' => url('/'),
    ],
    'primaryImageOfPage' => [
        '@type' => 'ImageObject',
        'url' => $shareImage['url'],
        'caption' => $shareImage['alt'],
    ],
], fn ($value) => $value !== null && $value !== ''), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

@stack('structured_data')
