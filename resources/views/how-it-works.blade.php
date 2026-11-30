@extends('layouts.public')

@section('title', __('home.how_page.title'))
@section('meta-description', __('home.how_page.description'))

@section('content')
    <section class="mx-auto max-w-7xl px-6 py-12 sm:py-16 lg:px-10">
        <div class="max-w-3xl">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('home.how_page.eyebrow') }}</p>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight text-[#173c35] sm:text-5xl">{{ __('home.how_page.title') }}</h1>
            <p class="mt-6 text-lg leading-8 text-[#5b6b64]">{{ __('home.how_page.description') }}</p>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach (['report', 'review', 'participate'] as $step)
                <article class="cp-tilt rounded-3xl border border-[#e1e7df] bg-white p-7 sm:p-8">
                    <span class="inline-flex size-11 items-center justify-center rounded-2xl bg-[#e7f0e5] text-sm font-bold text-[#426957]" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="mt-6 text-xl font-semibold text-[#23463b]">{{ __('home.how_page.'.$step.'_title') }}</h2>
                    <p class="mt-3 leading-7 text-[#687870]">{{ __('home.how_page.'.$step.'_description') }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-8 flex flex-col gap-4 rounded-[2rem] border border-[#dce4da] bg-[#e8eee5] p-7 sm:flex-row sm:items-center sm:justify-between sm:p-9">
            <div>
                <h2 class="text-xl font-semibold text-[#23463b]">{{ __('home.how_page.next_title') }}</h2>
                <p class="mt-2 leading-7 text-[#5b6b64]">{{ __('home.how_page.next_description') }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a class="inline-flex items-center justify-center rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]" href="{{ route('reports.create') }}">{{ __('home.hero.report_problem') }}</a>
                <a class="inline-flex items-center justify-center rounded-full border border-[#cbd8cc] px-5 py-3 text-sm font-semibold text-[#35564a] transition hover:bg-white" href="{{ route('reports.index') }}">{{ __('home.hero.view_reports') }}</a>
            </div>
        </div>
    </section>
@endsection
