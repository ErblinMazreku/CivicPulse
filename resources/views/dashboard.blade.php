@extends('layouts.auth')

@section('title', __('auth.dashboard.title'))

@section('content')
    <section class="mx-auto max-w-5xl">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ $roleLabel }}</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">
            {{ __('auth.dashboard.greeting', ['name' => $user->name]) }}
        </h1>

        <div class="mt-6 rounded-3xl border border-[#dce4dc] bg-[#eaf1e8] p-6 sm:p-8">
            <p class="text-sm font-semibold text-[#426957]">{{ __('auth.dashboard.role') }}</p>
            <p class="mt-2 text-lg font-semibold text-[#173c35]">{{ $roleLabel }}</p>
            <p class="mt-2 max-w-3xl leading-7 text-[#5b6b64]">{{ $roleDescription }}</p>
        </div>

        <div class="mt-6 grid gap-5 md:grid-cols-2">
            <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 sm:p-8">
                <h2 class="text-xl font-semibold text-[#23463b]">{{ __('auth.dashboard.reports_title') }}</h2>
                <p class="mt-3 leading-7 text-[#687870]">{{ __('auth.dashboard.reports_description') }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a class="rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]" href="{{ route('reports.index') }}">
                        {{ __('auth.dashboard.view_reports') }}
                    </a>
                    <a class="rounded-full bg-[#edf4eb] px-5 py-3 text-sm font-semibold text-[#35564a] transition hover:bg-[#dce9d9]" href="{{ route('reports.create') }}">
                        {{ __('auth.dashboard.create_report') }}
                    </a>
                </div>
            </article>

            <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 sm:p-8">
                <h2 class="text-xl font-semibold text-[#23463b]">{{ __('auth.dashboard.profile_title') }}</h2>
                <p class="mt-3 leading-7 text-[#687870]">{{ __('auth.dashboard.profile_description') }}</p>
                <a class="mt-6 inline-flex rounded-full bg-[#edf4eb] px-5 py-3 text-sm font-semibold text-[#35564a] transition hover:bg-[#dce9d9]" href="{{ route('profile.edit') }}">
                    {{ __('auth.dashboard.manage_profile') }}
                </a>
            </article>
        </div>
    </section>
@endsection
