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
        <header class="border-b border-[#e1e7df] bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-5 px-6 py-5 lg:px-10">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-semibold tracking-tight text-[#173c35]" aria-label="CivicPulse">
                    Civic<span class="text-[#4c8069]">Pulse</span>
                    <span class="ml-2 text-sm font-medium text-[#718078]">{{ __('admin.title') }}</span>
                </a>
                <div class="flex items-center gap-4 text-sm">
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

        <div class="mx-auto grid max-w-7xl gap-8 px-6 py-8 lg:grid-cols-[15rem_minmax(0,1fr)] lg:px-10">
            <aside class="h-fit rounded-3xl border border-[#e1e7df] bg-white p-4 shadow-sm">
                <nav class="flex flex-wrap gap-2 lg:flex-col" aria-label="{{ __('admin.title') }}">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#355b4c] transition hover:bg-[#edf4eb]">
                        {{ __('admin.navigation.dashboard') }}
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#355b4c] transition hover:bg-[#edf4eb]">
                        {{ __('admin.navigation.users') }}
                    </a>
                    <a href="{{ route('admin.municipalities.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#355b4c] transition hover:bg-[#edf4eb]">
                        {{ __('admin.navigation.municipalities') }}
                    </a>
                    <a href="{{ route('admin.organizations.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#355b4c] transition hover:bg-[#edf4eb]">
                        {{ __('admin.navigation.organizations') }}
                    </a>
                    <a href="{{ route('admin.volunteers.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#355b4c] transition hover:bg-[#edf4eb]">
                        {{ __('admin.navigation.volunteers') }}
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#355b4c] transition hover:bg-[#edf4eb]">
                        {{ __('admin.navigation.reports') }}
                    </a>
                    <a href="{{ route('admin.audit-logs.index') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#355b4c] transition hover:bg-[#edf4eb]">
                        {{ __('admin.navigation.audit') }}
                    </a>
                    <a href="{{ route('home') }}" class="rounded-2xl px-4 py-3 text-sm font-semibold text-[#718078] transition hover:bg-[#f3f6f1]">
                        {{ __('admin.navigation.home') }}
                    </a>
                </nav>
            </aside>

            <main class="min-w-0">
                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-[#c9dfcb] bg-[#edf6ec] px-5 py-4 text-sm text-[#315d41]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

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
    </body>
</html>
