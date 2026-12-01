<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('home.meta.description') }}">
        <title>{{ __('home.meta.title') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <x-global-feedback />

        <x-public-navigation />

        <main class="cp-page-enter pb-12 lg:pb-0">
            <section class="mx-auto grid max-w-7xl items-center gap-14 px-6 pb-20 pt-10 lg:grid-cols-[1.05fr_0.95fr] lg:px-10 lg:pb-28 lg:pt-16">
                <div>
                    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#dce4dc] bg-white/70 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#426957]">
                        <span class="size-2 rounded-full bg-[#74a785]"></span>
                        {{ __('home.hero.eyebrow') }}
                    </p>
                    <h1 class="max-w-3xl text-5xl font-semibold leading-[1.08] tracking-[-0.045em] text-[#173c35] sm:text-6xl lg:text-7xl">
                        {{ __('home.hero.title_first') }}
                        <span class="block text-[#6c9b7b]">{{ __('home.hero.title_second') }}</span>
                    </h1>
                    <p class="mt-7 max-w-xl text-lg leading-8 text-[#5b6b64]">
                        {{ __('home.hero.description') }}
                    </p>
                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-3 rounded-full bg-[#17483d] px-6 py-4 text-sm font-semibold text-white shadow-lg shadow-[#17483d]/10 transition hover:-translate-y-0.5 hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                            {{ __('home.hero.report_problem') }}
                            <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <a href="{{ route('reports.index') }}" class="rounded-full px-5 py-4 text-sm font-semibold text-[#35564a] transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                            {{ __('home.hero.view_reports') }}
                        </a>
                    </div>
                    <div class="mt-12 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-[#dce4dc] pt-6 text-sm text-[#687870]">
                        <span class="inline-flex items-center gap-2">
                            <svg class="size-4 text-[#4c8069]" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            {{ __('home.hero.citizens') }}
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="size-4 text-[#4c8069]" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            {{ __('home.hero.volunteers') }}
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="size-4 text-[#4c8069]" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            {{ __('home.hero.institutions') }}
                        </span>
                    </div>
                </div>

                <div class="cp-float relative mx-auto w-full max-w-xl">
                    <div class="absolute -left-7 top-12 size-28 rounded-full bg-[#dce9d9] blur-2xl sm:size-40"></div>
                    <div class="absolute -right-4 bottom-8 size-36 rounded-full bg-[#f0dfc8] blur-2xl sm:size-48"></div>
                    <div class="cp-tilt relative overflow-hidden rounded-[2rem] border border-white bg-[#e8eee5] p-5 shadow-[0_32px_90px_-40px_rgba(23,60,53,0.42)] sm:p-8">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#668276]">{{ __('home.visual.eyebrow') }}</p>
                                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-[#173c35]">{{ __('home.visual.title') }}</h2>
                            </div>
                            <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-white text-[#4c8069]">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z" stroke="currentColor" stroke-width="1.7" />
                                    <path d="M12 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" stroke="currentColor" stroke-width="1.7" />
                                </svg>
                            </span>
                        </div>

                        <div class="mt-8 rounded-3xl bg-[#173c35] p-6 text-white sm:p-7">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#b8d0bc]">{{ __('home.visual.statement') }}</p>
                            <div class="mt-7 grid grid-cols-3 gap-3">
                                <div class="rounded-2xl border border-white/15 bg-white/5 p-3 sm:p-4">
                                    <span class="grid size-9 place-items-center rounded-xl bg-[#d5e5d6] text-[#17483d]">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M12 20s7-3.5 7-9V5l-7-2-7 2v6c0 5.5 7 9 7 9Z" stroke="currentColor" stroke-width="1.7" />
                                            <path d="m9 11 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold">{{ __('home.visual.report') }}</p>
                                    <p class="mt-1 text-xs leading-5 text-[#c2d3cb]">{{ __('home.visual.report_description') }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/15 bg-white/5 p-3 sm:p-4">
                                    <span class="grid size-9 place-items-center rounded-xl bg-[#f1dfbf] text-[#6e4b19]">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8-3v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold">{{ __('home.visual.collaborate') }}</p>
                                    <p class="mt-1 text-xs leading-5 text-[#c2d3cb]">{{ __('home.visual.collaborate_description') }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/15 bg-white/5 p-3 sm:p-4">
                                    <span class="grid size-9 place-items-center rounded-xl bg-[#d9e3ed] text-[#35516b]">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M4 19h16M6 16V9l6-4 6 4v7m-9 0v-4h6v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold">{{ __('home.visual.improve') }}</p>
                                    <p class="mt-1 text-xs leading-5 text-[#c2d3cb]">{{ __('home.visual.improve_description') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-[#d4dfd4] bg-white/70 px-5 py-4">
                            <div>
                                <p class="text-sm font-semibold text-[#25473d]">{{ __('home.visual.contribution') }}</p>
                                <p class="mt-1 text-xs text-[#718078]">{{ __('home.visual.small_step') }}</p>
                            </div>
                            <svg class="size-5 shrink-0 text-[#6c9b7b]" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="cp-float-delayed absolute -bottom-5 -left-4 hidden items-center gap-3 rounded-2xl border border-[#e7e9df] bg-white px-4 py-3 shadow-lg sm:flex">
                        <span class="grid size-9 place-items-center rounded-xl bg-[#f5e8d4] text-[#8b672e]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z" stroke="currentColor" stroke-width="1.7" />
                                <path d="M12 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" stroke="currentColor" stroke-width="1.7" />
                            </svg>
                        </span>
                        <span class="text-sm font-medium text-[#35564a]">{{ __('home.visual.neighborhoods') }}</span>
                    </div>
                </div>
            </section>

            <section id="platforma" class="bg-white py-20 sm:py-24">
                <div class="mx-auto max-w-7xl px-6 lg:px-10">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('home.platform.eyebrow') }}</p>
                        <h2 class="mt-4 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">{{ __('home.platform.title') }}</h2>
                        <p class="mt-4 text-base leading-7 text-[#66756e]">{{ __('home.platform.description') }}</p>
                    </div>

                    <div class="mt-12 grid gap-5 md:grid-cols-3">
                        <a href="{{ route('reports.create') }}" aria-labelledby="platform-report-title" aria-describedby="platform-report-description" class="cp-tilt group block rounded-3xl border border-[#e5e9e2] bg-[#fafbf8] p-7 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-[#173c35]/5 focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                            <span class="grid size-12 place-items-center rounded-2xl bg-[#e2eee2] text-[#35644f]">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z" stroke="currentColor" stroke-width="1.7" />
                                    <path d="M12 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" stroke="currentColor" stroke-width="1.7" />
                                </svg>
                            </span>
                            <h3 id="platform-report-title" class="mt-6 text-xl font-semibold tracking-tight text-[#23463b]">{{ __('home.platform.report_title') }}</h3>
                            <p id="platform-report-description" class="mt-3 leading-7 text-[#687870]">{{ __('home.platform.report_description') }}</p>
                            <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#426957] group-hover:text-[#17483d]">{{ __('home.platform.report_action') }}</span>
                        </a>

                        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" aria-labelledby="platform-help-title" aria-describedby="platform-help-description" class="cp-tilt group block rounded-3xl border border-[#e5e9e2] bg-[#fafbf8] p-7 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-[#173c35]/5 focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                            <span class="grid size-12 place-items-center rounded-2xl bg-[#f5ead7] text-[#8b672e]">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8-3v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                                </svg>
                            </span>
                            <h3 id="platform-help-title" class="mt-6 text-xl font-semibold tracking-tight text-[#23463b]">{{ __('home.platform.help_title') }}</h3>
                            <p id="platform-help-description" class="mt-3 leading-7 text-[#687870]">{{ __('home.platform.help_description') }}</p>
                            <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#426957] group-hover:text-[#17483d]">{{ auth()->check() ? __('home.platform.dashboard_action') : __('home.platform.join_action') }}</span>
                        </a>

                        <a href="{{ route('reports.index') }}" aria-labelledby="platform-action-title" aria-describedby="platform-action-description" class="cp-tilt group block rounded-3xl border border-[#e5e9e2] bg-[#fafbf8] p-7 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-[#173c35]/5 focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                            <span class="grid size-12 place-items-center rounded-2xl bg-[#e4e9f0] text-[#4e6580]">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M5 19h14M7 16V9l5-4 5 4v7m-7 0v-4h4v4m-5-7h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <h3 id="platform-action-title" class="mt-6 text-xl font-semibold tracking-tight text-[#23463b]">{{ __('home.platform.action_title') }}</h3>
                            <p id="platform-action-description" class="mt-3 leading-7 text-[#687870]">{{ __('home.platform.action_description') }}</p>
                            <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#426957] group-hover:text-[#17483d]">{{ __('home.platform.view_reports') }}</span>
                        </a>
                    </div>
                </div>
            </section>

            <section id="si-funksionon" class="mx-auto grid max-w-7xl gap-12 px-6 py-20 sm:py-24 lg:grid-cols-[0.8fr_1.2fr] lg:px-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('home.how.eyebrow') }}</p>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">{{ __('home.how.title') }}</h2>
                    <p class="mt-4 max-w-lg leading-7 text-[#66756e]">{{ __('home.how.description') }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6">
                        <span class="text-sm font-semibold text-[#8aae91]">01</span>
                        <h3 class="mt-7 text-lg font-semibold text-[#23463b]">{{ __('home.how.step_one_title') }}</h3>
                        <p class="mt-2 text-sm leading-6 text-[#687870]">{{ __('home.how.step_one_description') }}</p>
                    </article>
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6">
                        <span class="text-sm font-semibold text-[#8aae91]">02</span>
                        <h3 class="mt-7 text-lg font-semibold text-[#23463b]">{{ __('home.how.step_two_title') }}</h3>
                        <p class="mt-2 text-sm leading-6 text-[#687870]">{{ __('home.how.step_two_description') }}</p>
                    </article>
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6">
                        <span class="text-sm font-semibold text-[#8aae91]">03</span>
                        <h3 class="mt-7 text-lg font-semibold text-[#23463b]">{{ __('home.how.step_three_title') }}</h3>
                        <p class="mt-2 text-sm leading-6 text-[#687870]">{{ __('home.how.step_three_description') }}</p>
                    </article>
                </div>
            </section>

            <section id="komuniteti" class="px-6 pb-20 lg:px-10 lg:pb-24">
                <div class="mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-[#173c35] px-7 py-12 text-white sm:px-12 sm:py-16">
                    <div class="grid items-center gap-8 md:grid-cols-[1fr_auto]">
                        <div class="max-w-2xl">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#b8d0bc]">{{ __('home.community.eyebrow') }}</p>
                            <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">{{ __('home.community.title') }}</h2>
                            <p class="mt-4 leading-7 text-[#d0ddd4]">{{ __('home.community.description') }}</p>
                        </div>
                        <a href="#platforma" class="inline-flex items-center justify-center gap-3 rounded-full bg-[#dcebdc] px-6 py-4 text-sm font-semibold text-[#173c35] transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#173c35]">
                            {{ __('home.community.action') }}
                            <svg class="size-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <x-site-footer />
        <x-mobile-navigation-dock />
    </body>
</html>
