<!DOCTYPE html>
<html lang="sq">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('Detajet e raportimit qytetar në CivicPulse.') }}">
        <title>{{ $report->title }} — CivicPulse</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <header class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-6 lg:px-10">
            <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-[#173c35]">CivicPulse</a>
            <nav class="flex items-center gap-5 text-sm font-medium text-[#52635d]" aria-label="{{ __('Navigimi kryesor') }}">
                <a class="transition hover:text-[#17483d]" href="{{ route('reports.index') }}">{{ __('Raportimet') }}</a>
                <a class="transition hover:text-[#17483d]" href="{{ route('reports.create') }}">{{ __('Raporto problem') }}</a>
            </nav>
        </header>

        <main class="mx-auto max-w-3xl px-6 pb-20 pt-8 lg:px-10">
            <a href="{{ route('reports.index') }}" class="text-sm font-semibold text-[#4c8069] hover:text-[#17483d]">← {{ __('Kthehu te raportimet') }}</a>

            @if (session('status'))
                <div role="status" class="mt-6 rounded-2xl border border-[#cfe0d0] bg-[#e7f0e5] px-5 py-4 text-sm font-medium text-[#355c45]">
                    {{ session('status') }}
                </div>
            @endif

            <article class="mt-6 rounded-[2rem] border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="rounded-full bg-[#e7f0e5] px-3 py-1.5 text-xs font-semibold text-[#426957]">{{ $report->category->label() }}</span>
                    <span class="rounded-full bg-[#f3f5f1] px-3 py-1.5 text-xs font-medium text-[#52635d]">{{ $report->status->label() }}</span>
                </div>
                <h1 class="mt-6 text-3xl font-semibold leading-tight tracking-tight text-[#173c35] sm:text-4xl">{{ $report->title }}</h1>
                <p class="mt-3 text-sm text-[#7b8982]">{{ __('Raportuar më :date', ['date' => $report->created_at->format('d.m.Y')]) }}</p>

                <div class="mt-8 border-t border-[#edf0eb] pt-7">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#52635d]">{{ __('Përshkrimi') }}</h2>
                    <p class="mt-3 whitespace-pre-line leading-7 text-[#455b51]">{{ $report->description }}</p>
                </div>

                <div class="mt-8 border-t border-[#edf0eb] pt-7">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#52635d]">{{ __('Vendndodhja') }}</h2>
                    <p class="mt-3 leading-7 text-[#455b51]">{{ $report->address }}</p>
                    @if ($report->latitude !== null && $report->longitude !== null)
                        <div class="mt-5 overflow-hidden rounded-2xl border border-[#d6dfd7]">
                            <iframe
                                id="report-location-map"
                                title="{{ __('Harta e vendndodhjes së raportimit') }}"
                                src="https://www.openstreetmap.org/export/embed.html?bbox={{ $report->longitude - 0.01 }},{{ $report->latitude - 0.01 }},{{ $report->longitude + 0.01 }},{{ $report->latitude + 0.01 }}&amp;layer=mapnik&amp;marker={{ $report->latitude }},{{ $report->longitude }}"
                                loading="lazy"
                                referrerpolicy="no-referrer"
                                class="w-full border-0"
                                style="height: 24rem"
                            ></iframe>
                        </div>
                        <a href="https://www.openstreetmap.org/?mlat={{ $report->latitude }}&mlon={{ $report->longitude }}#map=16/{{ $report->latitude }}/{{ $report->longitude }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex text-sm font-semibold text-[#4c8069] hover:text-[#17483d]">
                            {{ __('Hape vendndodhjen në OpenStreetMap') }} →
                        </a>
                    @endif
                </div>
            </article>
        </main>
    </body>
</html>
