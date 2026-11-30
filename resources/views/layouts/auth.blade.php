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
        <header class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-5 px-6 py-6 lg:px-10">
            <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-[#173c35]" aria-label="CivicPulse">
                Civic<span class="text-[#4c8069]">Pulse</span>
            </a>
            <nav class="flex flex-wrap items-center gap-3 text-sm font-medium text-[#52635d]" aria-label="{{ __('auth.nav.reports') }}">
                <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('reports.index') }}">
                    {{ __('auth.nav.reports') }}
                </a>
                @auth
                    @if (auth()->user()->hasVerifiedEmail())
                        <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('organizations.index') }}">
                            {{ __('organizations.nav') }}
                        </a>
                        <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('volunteer.profile') }}">
                            {{ __('volunteer.nav') }}
                        </a>
                        @if (auth()->user()->volunteerProfile?->status === \App\Enums\VolunteerProfileStatus::Verified)
                            <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('volunteer.assignments.index') }}">
                                {{ __('volunteer.tasks.nav') }}
                            </a>
                        @endif
                    @endif
                    <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('dashboard') }}">
                        {{ __('auth.nav.dashboard') }}
                    </a>
                    @can('access-administration')
                        <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('admin.dashboard') }}">
                            {{ __('auth.nav.admin') }}
                        </a>
                    @endcan
                    <span class="rounded-full bg-[#e7f0e5] px-3 py-2 text-xs font-semibold text-[#426957]">
                        {{ auth()->user()->role->label() }}
                    </span>
                    <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('profile.edit') }}">
                        {{ __('auth.nav.profile') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" type="submit">
                            {{ __('auth.nav.logout') }}
                        </button>
                    </form>
                @else
                    <a class="rounded-full px-3 py-2 transition hover:bg-white hover:text-[#17483d]" href="{{ route('login') }}">
                        {{ __('auth.nav.login') }}
                    </a>
                    <a class="rounded-full bg-[#17483d] px-4 py-2.5 font-semibold text-white transition hover:bg-[#10392f]" href="{{ route('register') }}">
                        {{ __('auth.nav.register') }}
                    </a>
                @endauth
            </nav>
        </header>

        <main class="mx-auto max-w-7xl px-6 pb-16 pt-6 lg:px-10">
            @if (session('status'))
                <div class="mx-auto mb-6 max-w-3xl rounded-2xl border border-[#c9dfcb] bg-[#edf6ec] px-5 py-4 text-sm text-[#315d41]" role="status">
                    {{ session('status') }}
                </div>
            @endif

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
    </body>
</html>
