<header class="border-b border-[#e1e7df] bg-white/95">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-4 px-6 py-5 lg:px-10">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ __('home.meta.home_link') }}">
            <span class="grid size-10 place-items-center rounded-2xl bg-[#17483d] text-white shadow-sm">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 13.5 9.5 19 20 6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 4.5a7.5 7.5 0 1 0 7.5 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </span>
            <span class="text-xl font-semibold tracking-tight text-[#173c35]">Civic<span class="text-[#4c8069]">Pulse</span></span>
        </a>

        <nav id="primary-navigation" class="cp-desktop-navigation hidden w-full items-center gap-1 text-sm font-medium text-[#52635d] xl:flex xl:w-auto xl:flex-1 xl:justify-center" aria-label="{{ __('home.navigation.label') }}">
            @php
                $navigationItems = [
                    ['route' => 'home', 'active' => 'home', 'label' => __('home.navigation.home')],
                    ['route' => 'reports.index', 'active' => ['reports.index', 'reports.show'], 'label' => __('home.navigation.reports')],
                    ['route' => 'how-it-works', 'active' => 'how-it-works', 'label' => __('home.navigation.how_it_works')],
                    ['route' => 'about', 'active' => 'about', 'label' => __('home.navigation.about')],
                ];
            @endphp

            @foreach ($navigationItems as $navigationItem)
                @php
                    $activeRoutePatterns = is_array($navigationItem['active']) ? $navigationItem['active'] : [$navigationItem['active']];
                    $isActive = request()->routeIs(...$activeRoutePatterns);
                @endphp
                <a
                    href="{{ route($navigationItem['route']) }}"
                    @class([
                        'whitespace-nowrap rounded-xl px-3 py-2 transition hover:bg-[#f3f6f1] hover:text-[#17483d]',
                        'bg-[#edf4eb] text-[#17483d]' => $isActive,
                    ])
                    @if ($isActive) aria-current="page" @endif
                >
                    {{ $navigationItem['label'] }}
                </a>
            @endforeach

            @auth
                @php
                    $isAccountRoute = request()->routeIs('dashboard', 'admin.*', 'municipality.*', 'organizations.*', 'volunteer.*', 'profile.*');
                @endphp
                <details class="cp-account-menu group relative shrink-0">
                    <summary
                        @class([
                            'flex cursor-pointer list-none items-center gap-2 whitespace-nowrap rounded-xl px-3 py-2 transition hover:bg-[#f3f6f1] hover:text-[#17483d]',
                            'bg-[#edf4eb] text-[#17483d]' => $isAccountRoute,
                        ])
                        aria-label="{{ __('auth.nav.account') }}"
                    >
                        {{ __('auth.nav.account') }}
                        <svg class="size-4 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </summary>
                    <div class="cp-account-menu-panel absolute right-0 top-full z-50 mt-2 grid w-64 gap-1 rounded-2xl border border-[#dce4da] bg-white p-2 text-sm shadow-xl">
                        <a @class([
                            'rounded-xl px-4 py-3 transition hover:bg-[#f3f6f1]',
                            'bg-[#edf4eb] text-[#17483d]' => request()->routeIs('dashboard', 'municipality.dashboard'),
                        ]) href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard', 'municipality.dashboard')) aria-current="page" @endif>
                            {{ __('auth.nav.dashboard') }}
                        </a>

                        @if (auth()->user()->hasVerifiedEmail())
                            <a @class([
                                'rounded-xl px-4 py-3 transition hover:bg-[#f3f6f1]',
                                'bg-[#edf4eb] text-[#17483d]' => request()->routeIs('organizations.*'),
                            ]) href="{{ route('organizations.index') }}" @if (request()->routeIs('organizations.*')) aria-current="page" @endif>
                                {{ __('organizations.nav') }}
                            </a>
                            <a @class([
                                'rounded-xl px-4 py-3 transition hover:bg-[#f3f6f1]',
                                'bg-[#edf4eb] text-[#17483d]' => request()->routeIs('volunteer.profile*'),
                            ]) href="{{ route('volunteer.profile') }}" @if (request()->routeIs('volunteer.profile*')) aria-current="page" @endif>
                                {{ __('volunteer.nav') }}
                            </a>
                            @if (auth()->user()->volunteerProfile?->status === \App\Enums\VolunteerProfileStatus::Verified)
                                <a @class([
                                    'rounded-xl px-4 py-3 transition hover:bg-[#f3f6f1]',
                                    'bg-[#edf4eb] text-[#17483d]' => request()->routeIs('volunteer.assignments.*'),
                                ]) href="{{ route('volunteer.assignments.index') }}" @if (request()->routeIs('volunteer.assignments.*')) aria-current="page" @endif>
                                    {{ __('volunteer.tasks.nav') }}
                                </a>
                            @endif
                        @endif

                        @can('access-administration')
                            <a @class([
                                'rounded-xl px-4 py-3 transition hover:bg-[#f3f6f1]',
                                'bg-[#edf4eb] text-[#17483d]' => request()->routeIs('admin.*'),
                            ]) href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif>
                                {{ __('auth.nav.admin') }}
                            </a>
                        @endcan

                        <a @class([
                            'rounded-xl px-4 py-3 transition hover:bg-[#f3f6f1]',
                            'bg-[#edf4eb] text-[#17483d]' => request()->routeIs('profile.*'),
                        ]) href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>
                            {{ __('auth.nav.profile') }}
                        </a>

                        <form class="border-t border-[#e1e7df] pt-1" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full rounded-xl px-4 py-3 text-left transition hover:bg-[#f3f6f1] hover:text-[#17483d]" type="submit">{{ __('auth.nav.logout') }}</button>
                        </form>
                    </div>
                </details>
            @else
                <a class="whitespace-nowrap rounded-xl px-3 py-2 transition hover:bg-[#f3f6f1] hover:text-[#17483d]" href="{{ route('login') }}">{{ __('auth.nav.login') }}</a>
                <a class="whitespace-nowrap rounded-xl px-3 py-2 transition hover:bg-[#f3f6f1] hover:text-[#17483d]" href="{{ route('register') }}">{{ __('auth.nav.register') }}</a>
            @endauth

            <a class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-full bg-[#17483d] px-4 py-2.5 font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4c8069] focus-visible:ring-offset-2" href="{{ route('reports.create') }}">
                {{ __('home.hero.report_problem') }}
            </a>
        </nav>

        <div class="ml-auto flex items-center gap-2">
            <x-language-switcher />
            <x-theme-toggle />
        </div>
    </div>
</header>
