<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('meta-description')">
        <title>@yield('title') — CivicPulse</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <x-global-feedback />
        <x-public-navigation />

        <main class="cp-page-enter pb-28 xl:pb-16">
            @yield('content')
        </main>

        <x-site-footer />

        <x-mobile-navigation-dock />
    </body>
</html>
