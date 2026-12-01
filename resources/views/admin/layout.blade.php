<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('admin.dashboard.intro') }}">
        <title>@yield('title') — CivicPulse</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <x-global-feedback />

        <header class="border-b border-[#e1e7df] bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-5 sm:gap-5 sm:px-6 xl:px-10">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-semibold tracking-tight text-[#173c35]" aria-label="CivicPulse">
                    Civic<span class="text-[#4c8069]">Pulse</span>
                    <span class="ml-2 text-sm font-medium text-[#718078]">{{ __('admin.title') }}</span>
                </a>
                <div class="flex items-center gap-4 text-sm">
                    <x-language-switcher />
                    <x-theme-toggle />
                    <span class="hidden font-medium text-[#52635d] sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-full border border-[#dce4da] px-4 py-2 font-semibold text-[#355b4c] transition hover:bg-[#f3f6f1]" type="submit">
                            {{ __('auth.nav.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <div class="cp-admin-layout-grid mx-auto grid max-w-7xl gap-8 px-6 py-8 pb-28 xl:grid-cols-[15rem_minmax(0,1fr)] xl:px-10 xl:pb-8">
            <aside id="admin-navigation" class="hidden h-fit rounded-3xl border border-[#e1e7df] bg-white p-4 shadow-sm xl:block">
                <nav class="flex flex-wrap gap-2 xl:flex-col" aria-label="{{ __('admin.title') }}">
                    @php
                        $navigationItems = [
                            ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => __('admin.navigation.dashboard')],
                            ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => __('admin.navigation.users')],
                            ['route' => 'admin.municipalities.index', 'active' => 'admin.municipalities.*', 'label' => __('admin.navigation.municipalities')],
                            ['route' => 'admin.organizations.index', 'active' => 'admin.organizations.*', 'label' => __('admin.navigation.organizations')],
                            ['route' => 'admin.volunteers.index', 'active' => 'admin.volunteers.*', 'label' => __('admin.navigation.volunteers')],
                            ['route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'label' => __('admin.navigation.reports')],
                            ['route' => 'admin.audit-logs.index', 'active' => 'admin.audit-logs.*', 'label' => __('admin.navigation.audit')],
                            ['route' => 'home', 'active' => 'home', 'label' => __('admin.navigation.home')],
                        ];
                    @endphp

                    @foreach ($navigationItems as $navigationItem)
                        <a
                            href="{{ route($navigationItem['route']) }}"
                            @class([
                                'rounded-2xl px-4 py-3 text-sm font-semibold transition',
                                'bg-[#edf4eb] text-[#17483d]' => request()->routeIs($navigationItem['active']),
                                'text-[#355b4c] hover:bg-[#edf4eb]' => ! request()->routeIs($navigationItem['active']) && $navigationItem['route'] !== 'home',
                                'text-[#718078] hover:bg-[#f3f6f1]' => ! request()->routeIs($navigationItem['active']) && $navigationItem['route'] === 'home',
                            ])
                            @if (request()->routeIs($navigationItem['active'])) aria-current="page" @endif
                        >
                            {{ $navigationItem['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <main class="cp-page-enter min-w-0">
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-[#e9c9c4] bg-[#fff3f1] px-5 py-4 text-sm text-[#8b3c32]" role="alert" aria-live="assertive">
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
        </div>
        <x-site-footer />
        <x-mobile-navigation-dock />
    </body>
</html>
