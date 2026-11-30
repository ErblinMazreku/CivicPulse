@extends('layouts.auth')

@section('title', $organization->name)

@section('content')
    <section class="mx-auto max-w-6xl">
        <a href="{{ route('organizations.index') }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ __('organizations.dashboard.back_to_list') }}</a>
        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ $organization->name }}</h1>
                <p class="mt-2 leading-7 text-[#66756e]">{{ __('organizations.dashboard.intro') }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('organizations.profile.edit', $organization) }}" class="rounded-full bg-[#edf4eb] px-4 py-2.5 text-sm font-semibold text-[#355b4c] transition hover:bg-[#dfeadd]">{{ __('organizations.dashboard.profile') }}</a>
                <a href="{{ route('organizations.members.index', $organization) }}" class="rounded-full bg-[#17483d] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('organizations.dashboard.manage_members') }}</a>
                <a href="{{ route('organizations.campaigns.index', $organization) }}" class="rounded-full bg-[#315d41] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#234b34]">{{ __('organizations.dashboard.campaigns') }}</a>
            </div>
        </div>

        <section class="cp-stagger mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('organizations.dashboard.title') }}">
            <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-[#718078]">{{ __('organizations.dashboard.members') }}</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]" data-count-up="{{ $organization->active_members_count }}">{{ number_format($organization->active_members_count) }}</p>
            </article>
            <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-[#718078]">{{ __('organizations.dashboard.volunteers') }}</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]" data-count-up="{{ $organization->active_volunteers_count }}">{{ number_format($organization->active_volunteers_count) }}</p>
            </article>
            <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-[#718078]">{{ __('organizations.dashboard.service_areas') }}</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]" data-count-up="{{ $organization->municipalities->count() }}">{{ number_format($organization->municipalities->count()) }}</p>
            </article>
            <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-[#718078]">{{ __('organizations.dashboard.pending_members') }}</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]" data-count-up="{{ $organization->pending_members_count }}">{{ number_format($organization->pending_members_count) }}</p>
            </article>
        </section>

        <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-semibold text-[#23463b]">{{ __('organizations.application.service_areas') }}</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                @forelse ($organization->municipalities as $municipality)
                    <span class="rounded-full bg-[#edf4eb] px-3 py-1.5 text-sm font-medium text-[#355b4c]">{{ $municipality->localizedName() }}</span>
                @empty
                    <p class="text-sm text-[#718078]">—</p>
                @endforelse
            </div>
        </section>

        <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-semibold text-[#23463b]">{{ __('organizations.dashboard.activity') }}</h2>
            <div class="mt-4 divide-y divide-[#edf0eb]">
                @forelse ($activityLogs as $activityLog)
                    <article class="py-4 first:pt-0 last:pb-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-semibold text-[#355b4c]">{{ __('admin.audit.actions.'.$activityLog->action) }}</p>
                            <time class="text-xs text-[#718078]">{{ $activityLog->created_at->format('d.m.Y H:i') }}</time>
                        </div>
                        <p class="mt-1 text-sm text-[#718078]">{{ $activityLog->actor?->name ?? '—' }}</p>
                    </article>
                @empty
                    <p class="py-4 text-sm text-[#718078]">{{ __('organizations.dashboard.activity_empty') }}</p>
                @endforelse
            </div>
        </section>
    </section>
@endsection
