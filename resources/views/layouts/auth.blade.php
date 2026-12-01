<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('auth.login.intro') }}">
        <title>@yield('title') — CivicPulse</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <x-global-feedback />

        <x-public-navigation />

        <main class="cp-page-enter mx-auto max-w-7xl px-6 pb-28 pt-6 xl:px-10 xl:pb-16">
            @if ($errors->any())
                <div class="mx-auto mb-6 max-w-3xl rounded-2xl border border-[#e9c9c4] bg-[#fff3f1] px-5 py-4 text-sm text-[#8b3c32]" role="alert" aria-live="assertive">
                    <p class="font-semibold">{{ __('auth.errors_heading') }}</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
        <x-site-footer />
        <x-mobile-navigation-dock />
    </body>
</html>
