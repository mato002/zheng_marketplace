<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ \App\Support\LocaleManager::currentMeta()['dir'] ?? 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ \App\Models\Setting::get('site_name', config('app.name', 'Zheng Marketplace')) }}</title>

        @if($favicon = \App\Models\Setting::faviconUrl())
            <link rel="icon" href="{{ route('favicon') }}" type="{{ \App\Models\Setting::faviconMimeType() }}">
            <link rel="shortcut icon" href="{{ route('favicon') }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-primary-text antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6 bg-secondary-bg">
            <div class="mb-2 flex items-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center font-heading font-extrabold text-2xl tracking-tight hover:opacity-80 transition">
                    <x-site-logo class="text-2xl" img-class="h-10 w-10 flex-shrink-0 rounded object-cover" />
                </a>
                <x-language-switcher />
            </div>

            <div class="w-full max-w-md mx-auto mt-4 px-4 sm:px-6 py-6 sm:py-8 bg-white shadow-soft overflow-hidden rounded-2xl border border-border">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
