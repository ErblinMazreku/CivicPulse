<footer class="cp-site-footer mt-12 border-t border-[#e1e7df] bg-[#173c35] text-white">
    <div class="cp-site-footer-main mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,0.8fr)_minmax(0,0.8fr)_minmax(0,0.8fr)] xl:px-10">
        <div class="max-w-sm">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-lg font-semibold tracking-tight text-white">
                <span class="grid size-10 place-items-center rounded-2xl bg-white/10 text-[#dcebdc]">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 13.5 9.5 19 20 6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 4.5a7.5 7.5 0 1 0 7.5 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </span>
                CivicPulse
            </a>
            <p class="mt-4 max-w-xs text-sm leading-6 text-[#d0ddd4]">{{ __('home.footer') }}</p>
        </div>

        <nav aria-label="{{ __('ui.footer.explore') }}">
            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-[#b8d0bc]">{{ __('ui.footer.explore') }}</h2>
            <ul class="mt-4 grid gap-3 text-sm text-[#d0ddd4]">
                <li><a class="transition hover:text-white" href="{{ route('reports.index') }}">{{ __('home.navigation.reports') }}</a></li>
                <li><a class="transition hover:text-white" href="{{ route('how-it-works') }}">{{ __('home.navigation.how_it_works') }}</a></li>
                <li><a class="transition hover:text-white" href="{{ route('about') }}">{{ __('home.navigation.about') }}</a></li>
            </ul>
        </nav>

        <nav aria-label="{{ __('ui.footer.participate') }}">
            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-[#b8d0bc]">{{ __('ui.footer.participate') }}</h2>
            <ul class="mt-4 grid gap-3 text-sm text-[#d0ddd4]">
                <li><a class="transition hover:text-white" href="{{ route('reports.create') }}">{{ __('home.hero.report_problem') }}</a></li>
                @guest
                    <li><a class="transition hover:text-white" href="{{ route('register') }}">{{ __('auth.nav.register') }}</a></li>
                @else
                    <li><a class="transition hover:text-white" href="{{ route('dashboard') }}">{{ __('auth.nav.dashboard') }}</a></li>
                @endguest
            </ul>
        </nav>

        <div>
            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-[#b8d0bc]">{{ __('ui.footer.account') }}</h2>
            <p class="mt-4 text-sm leading-6 text-[#d0ddd4]">{{ __('ui.footer.account_description') }}</p>
            <a class="mt-5 inline-flex items-center justify-center rounded-full bg-[#dcebdc] px-5 py-3 text-sm font-semibold text-[#173c35] transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#173c35]" href="{{ auth()->check() ? route('profile.edit') : route('login') }}">
                {{ auth()->check() ? __('auth.nav.profile') : __('auth.nav.login') }}
            </a>
        </div>
    </div>

    <div class="cp-site-footer-bottom border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 pb-24 text-xs text-[#c2d3cb] sm:flex-row sm:items-center sm:justify-between sm:px-6 xl:px-10 xl:pb-5">
            <p>© {{ now()->year }} CivicPulse. {{ __('ui.footer.copyright') }}</p>
        </div>
    </div>
</footer>
