<!DOCTYPE html>
<html lang="sq">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('Shiko raportimet qytetare të CivicPulse.') }}">
        <title>{{ __('Raportimet qytetare — CivicPulse') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <header class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-6 lg:px-10">
            <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-[#173c35]">CivicPulse</a>
            <nav class="flex items-center gap-5 text-sm font-medium text-[#52635d]" aria-label="{{ __('Navigimi kryesor') }}">
                <a class="transition hover:text-[#17483d]" href="{{ route('reports.create') }}">{{ __('Raporto problem') }}</a>
                <a class="transition hover:text-[#17483d]" href="{{ route('home') }}">{{ __('Faqja kryesore') }}</a>
            </nav>
        </header>

        <main class="mx-auto max-w-7xl px-6 pb-20 pt-8 lg:px-10">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('Zëri i komunitetit') }}</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">{{ __('Raportimet qytetare') }}</h1>
                    <p class="mt-3 max-w-2xl leading-7 text-[#66756e]">{{ __('Problemet e raportuara nga qytetarët dhe vendndodhjet e tyre.') }}</p>
                </div>
                <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">{{ __('Raporto një problem') }}</a>
            </div>

            <div class="mt-9 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($reports as $report)
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#173c35]/5">
                        <div class="flex items-start justify-between gap-4">
                            <span class="rounded-full bg-[#e7f0e5] px-3 py-1.5 text-xs font-semibold text-[#426957]">{{ $report->category->label() }}</span>
                            <span class="text-xs text-[#7b8982]">{{ $report->created_at->format('d.m.Y') }}</span>
                        </div>
                        <h2 class="mt-5 text-lg font-semibold leading-7 text-[#23463b]">
                            <a class="transition hover:text-[#6c9b7b]" href="{{ route('reports.show', $report) }}">{{ $report->title }}</a>
                        </h2>
                        <p class="mt-2 line-clamp-3 leading-6 text-[#687870]">{{ $report->description }}</p>
                        <div class="mt-5 flex items-center justify-between gap-4 border-t border-[#edf0eb] pt-4">
                            <span class="truncate text-sm text-[#718078]">{{ $report->address }}</span>
                            <span class="shrink-0 rounded-full bg-[#f3f5f1] px-3 py-1.5 text-xs font-medium text-[#52635d]">{{ $report->status->label() }}</span>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-[#cbd8cc] bg-white p-8 md:col-span-2 xl:col-span-3">
                        <h2 class="text-lg font-semibold text-[#23463b]">{{ __('Nuk ka ende raportime.') }}</h2>
                        <p class="mt-2 text-[#687870]">{{ __('Bëhu i pari që ndan një problem në komunitetin tënd.') }}</p>
                        <a href="{{ route('reports.create') }}" class="mt-5 inline-flex rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('Krijo raportimin e parë') }}</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $reports->links() }}
            </div>
        </main>
    </body>
</html>
