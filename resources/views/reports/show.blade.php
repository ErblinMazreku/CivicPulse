<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('reports.page.detail_meta') }}">
        <title>{{ $report->title }} — CivicPulse</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <x-global-feedback />

        <x-public-navigation />

        <main class="cp-page-enter mx-auto max-w-3xl px-6 pb-28 pt-8 xl:px-10 xl:pb-20">
            <a href="{{ route('reports.index') }}" class="text-sm font-semibold text-[#4c8069] hover:text-[#17483d]">← {{ __('reports.page.back_to_reports') }}</a>

            <article class="cp-tilt mt-6 rounded-[2rem] border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="rounded-full bg-[#e7f0e5] px-3 py-1.5 text-xs font-semibold text-[#426957]">{{ $report->category->label() }}</span>
                    <span class="rounded-full bg-[#f3f5f1] px-3 py-1.5 text-xs font-medium text-[#52635d]">{{ $report->status->label() }}</span>
                </div>
                <h1 class="mt-6 text-3xl font-semibold leading-tight tracking-tight text-[#173c35] sm:text-4xl">{{ $report->title }}</h1>
                <p class="mt-3 text-sm text-[#7b8982]">{{ __('reports.form.reported_at', ['date' => $report->created_at->format('d.m.Y')]) }}</p>

                <div class="mt-8 border-t border-[#edf0eb] pt-7">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#52635d]">{{ __('reports.form.description_section') }}</h2>
                    <p class="mt-3 whitespace-pre-line leading-7 text-[#455b51]">{{ $report->description }}</p>
                </div>

                <div class="mt-8 border-t border-[#edf0eb] pt-7">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#52635d]">{{ __('reports.form.location_section') }}</h2>
                    <p class="mt-3 leading-7 text-[#455b51]">{{ $report->address }}</p>
                    @if ($report->municipality)
                        <p class="mt-2 text-sm font-medium text-[#52635d]">{{ __('reports.form.municipality') }}: {{ $report->municipality->localizedName() }}</p>
                    @endif
                    @if ($report->latitude !== null && $report->longitude !== null)
                        <div class="mt-5 overflow-hidden rounded-2xl border border-[#d6dfd7]">
                            <iframe
                                id="report-location-map"
                                title="{{ __('reports.form.detail_map_label') }}"
                                src="https://www.openstreetmap.org/export/embed.html?bbox={{ $report->longitude - 0.01 }},{{ $report->latitude - 0.01 }},{{ $report->longitude + 0.01 }},{{ $report->latitude + 0.01 }}&amp;layer=mapnik&amp;marker={{ $report->latitude }},{{ $report->longitude }}"
                                loading="lazy"
                                referrerpolicy="no-referrer"
                                class="w-full border-0"
                                style="height: 24rem"
                            ></iframe>
                        </div>
                        <a href="https://www.openstreetmap.org/?mlat={{ $report->latitude }}&mlon={{ $report->longitude }}#map=16/{{ $report->latitude }}/{{ $report->longitude }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex text-sm font-semibold text-[#4c8069] hover:text-[#17483d]">
                            {{ __('reports.form.open_map') }} →
                        </a>
                    @endif
                </div>
            </article>
        </main>
        <x-site-footer />
        <x-mobile-navigation-dock />
    </body>
</html>
