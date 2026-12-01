@extends('layouts.public')

@section('title', __('home.about_page.title'))
@section('meta-description', __('home.about_page.description'))

@section('content')
    <section class="mx-auto max-w-7xl px-6 py-12 sm:py-16 lg:px-10">
        <div class="cp-tilt rounded-[2rem] border border-[#e1e7df] bg-white p-8 shadow-sm sm:p-12">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('home.about_page.eyebrow') }}</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold tracking-tight text-[#173c35] sm:text-5xl">{{ __('home.about_page.title') }}</h1>
            <p class="mt-6 max-w-3xl text-lg leading-8 text-[#5b6b64]">{{ __('home.about_page.description') }}</p>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach (['citizens', 'organizations', 'municipalities'] as $audience)
                <article class="cp-tilt rounded-3xl border border-[#e1e7df] bg-white p-7">
                    <span class="grid size-11 place-items-center rounded-2xl bg-[#e7f0e5] text-sm font-bold text-[#426957]" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="mt-6 text-xl font-semibold text-[#23463b]">{{ __('home.about_page.'.$audience.'_title') }}</h2>
                    <p class="mt-3 leading-7 text-[#687870]">{{ __('home.about_page.'.$audience.'_description') }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-8 flex flex-col gap-6 rounded-[2rem] bg-[#173c35] p-8 text-white sm:flex-row sm:items-center sm:justify-between sm:p-10">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-semibold">{{ __('home.about_page.callout_title') }}</h2>
                <p class="mt-3 leading-7 text-[#d0ddd4]">{{ __('home.about_page.callout_description') }}</p>
            </div>
            <a class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#dcebdc] px-6 py-3.5 text-sm font-semibold text-[#173c35] transition hover:bg-white" href="{{ route('reports.index') }}">
                {{ __('home.about_page.callout_action') }}
            </a>
        </div>
    </section>
@endsection
