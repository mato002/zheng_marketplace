<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ \App\Models\Setting::get('site_name', config('app.name', 'Zheng Marketplace')) }} - Admin</title>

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
    <body class="admin-layout font-sans text-primary-text bg-secondary-bg antialiased" x-data="{ sidebarOpen: false }">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Area -->
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
                <!-- Page Content (Turbo Frame) -->
                <turbo-frame id="admin-content" data-turbo-action="advance" class="turbo-frame-shell grow block">
                    <span class="hidden" data-page-title="{{ config('app.name', 'Zheng Marketplace') }} - Admin"></span>

                    {{-- Sticky header lives inside the frame so page titles update on navigation --}}
                    @include('layouts.header')

                    <main class="w-full p-4 sm:p-6 lg:p-8">
                        {{ $slot }}
                    </main>
                    @include('partials.flash')
                </turbo-frame>
            </div>
        </div>
        <x-admin.quick-create-modals />
    </body>
</html>
