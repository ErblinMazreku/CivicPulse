@auth
    @php
        $role = auth()->user()->role;
        $navigationItems = match ($role) {
            \App\Enums\UserRole::SuperAdmin => [
                ['label' => __('ui.dock.overview'), 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
                ['label' => __('ui.dock.users'), 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'users'],
                ['label' => __('ui.dock.reports'), 'route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'icon' => 'reports'],
            ],
            \App\Enums\UserRole::MunicipalityAdmin => [
                ['label' => __('ui.dock.overview'), 'route' => 'municipality.dashboard', 'active' => 'municipality.dashboard', 'icon' => 'home'],
                ['label' => __('ui.dock.reports'), 'route' => 'reports.index', 'active' => ['reports.index', 'reports.show'], 'icon' => 'reports'],
                ['label' => __('ui.dock.report'), 'route' => 'reports.create', 'active' => 'reports.create', 'icon' => 'plus', 'prominent' => true],
            ],
            \App\Enums\UserRole::OrganizationAdmin => [
                ['label' => __('ui.dock.overview'), 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home'],
                ['label' => __('ui.dock.organizations'), 'route' => 'organizations.index', 'active' => 'organizations.*', 'icon' => 'building'],
                ['label' => __('ui.dock.reports'), 'route' => 'reports.index', 'active' => ['reports.index', 'reports.show'], 'icon' => 'reports'],
            ],
            \App\Enums\UserRole::Volunteer => [
                ['label' => __('ui.dock.overview'), 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home'],
                ['label' => __('ui.dock.tasks'), 'route' => 'volunteer.assignments.index', 'active' => 'volunteer.assignments.*', 'icon' => 'tasks'],
                ['label' => __('ui.dock.organizations'), 'route' => 'organizations.index', 'active' => 'organizations.*', 'icon' => 'building'],
            ],
            default => [
                ['label' => __('ui.dock.overview'), 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home'],
                ['label' => __('ui.dock.reports'), 'route' => 'reports.index', 'active' => ['reports.index', 'reports.show'], 'icon' => 'reports'],
                ['label' => __('ui.dock.report'), 'route' => 'reports.create', 'active' => 'reports.create', 'icon' => 'plus', 'prominent' => true],
            ],
        };
        $moreItems = match ($role) {
            \App\Enums\UserRole::SuperAdmin => [
                ['label' => __('ui.dock.municipalities'), 'route' => 'admin.municipalities.index', 'active' => 'admin.municipalities.*'],
                ['label' => __('ui.dock.organizations'), 'route' => 'admin.organizations.index', 'active' => 'admin.organizations.*'],
                ['label' => __('ui.dock.volunteers'), 'route' => 'admin.volunteers.index', 'active' => 'admin.volunteers.*'],
                ['label' => __('ui.dock.audit_logs'), 'route' => 'admin.audit-logs.index', 'active' => 'admin.audit-logs.*'],
                ['label' => __('ui.dock.profile'), 'route' => 'profile.edit', 'active' => 'profile.*'],
                ['label' => __('ui.dock.home'), 'route' => 'home', 'active' => 'home'],
            ],
            \App\Enums\UserRole::OrganizationAdmin => [
                ['label' => __('ui.dock.apply_for_organization'), 'route' => 'organizations.apply', 'active' => 'organizations.apply'],
                ['label' => __('ui.dock.profile'), 'route' => 'profile.edit', 'active' => 'profile.*'],
                ['label' => __('ui.dock.home'), 'route' => 'home', 'active' => 'home'],
            ],
            \App\Enums\UserRole::Volunteer => [
                ['label' => __('ui.dock.reports'), 'route' => 'reports.index', 'active' => ['reports.index', 'reports.show']],
                ['label' => __('ui.dock.profile'), 'route' => 'volunteer.profile', 'active' => 'volunteer.profile*'],
                ['label' => __('ui.dock.home'), 'route' => 'home', 'active' => 'home'],
            ],
            \App\Enums\UserRole::MunicipalityAdmin => [
                ['label' => __('ui.dock.profile'), 'route' => 'profile.edit', 'active' => 'profile.*'],
                ['label' => __('ui.dock.home'), 'route' => 'home', 'active' => 'home'],
            ],
            default => [
                ['label' => __('ui.dock.profile'), 'route' => 'profile.edit', 'active' => 'profile.*'],
                ['label' => __('ui.dock.home'), 'route' => 'home', 'active' => 'home'],
            ],
        };
    @endphp
@endauth

@guest
    @php
        $navigationItems = [
            ['label' => __('ui.dock.home'), 'route' => 'home', 'active' => 'home', 'icon' => 'home'],
            ['label' => __('ui.dock.reports'), 'route' => 'reports.index', 'active' => ['reports.index', 'reports.show'], 'icon' => 'reports'],
            ['label' => __('ui.dock.report'), 'route' => 'reports.create', 'active' => 'reports.create', 'icon' => 'plus', 'prominent' => true],
        ];
        $moreItems = [
            ['label' => __('ui.dock.login'), 'route' => 'login'],
            ['label' => __('ui.dock.register'), 'route' => 'register'],
        ];
    @endphp
@endguest

@php
    $moreItems = array_merge($moreItems, [
        ['label' => __('home.navigation.how_it_works'), 'route' => 'how-it-works', 'active' => 'how-it-works'],
        ['label' => __('home.navigation.about'), 'route' => 'about', 'active' => 'about'],
    ]);

    $activeMoreItem = null;

    foreach ($moreItems as $moreItem) {
        $activeRoutePatterns = $moreItem['active'] ?? [$moreItem['route']];
        $activeRoutePatterns = is_array($activeRoutePatterns) ? $activeRoutePatterns : [$activeRoutePatterns];

        if (request()->routeIs(...$activeRoutePatterns)) {
            $activeMoreItem = $moreItem;

            break;
        }
    }
@endphp

<nav class="cp-mobile-navigation-dock fixed inset-x-3 bottom-[calc(0.75rem+env(safe-area-inset-bottom))] z-50 mx-auto max-w-2xl rounded-[1.6rem] border border-[#dce4da] bg-white px-2 py-2 shadow-[0_12px_40px_-16px_rgba(23,60,53,0.35)] xl:hidden" data-mobile-navigation-dock aria-label="{{ __('ui.dock.navigation') }}">
        <ul class="flex items-end justify-around gap-1">
            @foreach ($navigationItems as $item)
                @php
                    $activeRoutePatterns = is_array($item['active']) ? $item['active'] : [$item['active']];
                    $isActive = request()->routeIs(...$activeRoutePatterns);
                @endphp
                <li class="min-w-0 flex-1">
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'flex min-h-14 flex-col items-center justify-center gap-1 rounded-2xl px-1 text-[0.6rem] font-semibold leading-tight transition',
                            'bg-[#edf4eb] text-[#17483d] shadow-sm' => $isActive && ! ($item['prominent'] ?? false),
                            'text-[#718078] hover:bg-[#f3f6f1] hover:text-[#17483d]' => ! $isActive && ! ($item['prominent'] ?? false),
                            '-mt-5 min-h-16 rounded-2xl bg-[#17483d] px-3 text-white shadow-lg shadow-[#17483d]/20 hover:bg-[#10392f]' => $item['prominent'] ?? false,
                        ])
                        @if ($isActive) aria-current="page" @endif
                    >
                        @if ($item['icon'] === 'home')
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" /></svg>
                        @elseif ($item['icon'] === 'users')
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8-3v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
                        @elseif ($item['icon'] === 'building')
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 21V5l8-3 8 3v16M2 21h20M8 8h1m6 0h1M8 12h1m6 0h1M10 21v-4h4v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        @elseif ($item['icon'] === 'reports')
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" /><path d="M14 3v5h5m-9 5h5m-5 4h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
                        @elseif ($item['icon'] === 'tasks')
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5h10M9 12h10M9 19h10M4 5l1 1 2-2m-3 8 1 1 2-2m-3 8 1 1 2-2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        @elseif ($item['icon'] === 'profile')
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.7" /><path d="M4 21a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" /></svg>
                        @else
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" /></svg>
                        @endif
                        <span class="max-w-full break-words text-center leading-tight">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
            <li class="min-w-0 flex-1">
                <details class="relative">
                    <summary
                        @class([
                            'flex min-h-14 cursor-pointer list-none flex-col items-center justify-center gap-1 rounded-2xl px-1 text-[0.6rem] font-semibold leading-tight transition hover:bg-[#f3f6f1] hover:text-[#17483d] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4c8069]',
                            'bg-[#edf4eb] text-[#17483d] shadow-sm' => $activeMoreItem !== null,
                            'text-[#718078]' => $activeMoreItem === null,
                        ])
                        aria-label="{{ $activeMoreItem ? __('ui.dock.more_current_page', ['page' => $activeMoreItem['label']]) : __('ui.dock.more') }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="5" cy="12" r="1.5" fill="currentColor" /><circle cx="12" cy="12" r="1.5" fill="currentColor" /><circle cx="19" cy="12" r="1.5" fill="currentColor" /></svg>
                        <span class="max-w-full break-words text-center leading-tight">{{ $activeMoreItem['label'] ?? __('ui.dock.more') }}</span>
                        @if ($activeMoreItem)
                            <span class="text-[0.5rem] uppercase tracking-wide">{{ __('ui.dock.more') }}</span>
                        @endif
                    </summary>
                    <div class="absolute bottom-full right-0 mb-3 min-w-48 rounded-2xl border border-[#dce4da] bg-white p-2 shadow-xl">
                        @foreach ($moreItems as $moreItem)
                            @php
                                $activeRoutePatterns = $moreItem['active'] ?? [$moreItem['route']];
                                $activeRoutePatterns = is_array($activeRoutePatterns) ? $activeRoutePatterns : [$activeRoutePatterns];
                                $isActive = request()->routeIs(...$activeRoutePatterns);
                            @endphp
                            <a
                                @class([
                                    'block rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-[#edf4eb]',
                                    'bg-[#edf4eb] text-[#17483d]' => $isActive,
                                    'text-[#355b4c]' => ! $isActive,
                                ])
                                href="{{ route($moreItem['route']) }}"
                                @if ($isActive) aria-current="page" @endif
                            >
                                {{ $moreItem['label'] }}
                            </a>
                        @endforeach
                    </div>
                </details>
            </li>
        </ul>
</nav>
