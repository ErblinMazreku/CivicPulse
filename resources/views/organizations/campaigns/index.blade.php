@extends('layouts.auth')

@section('title', __('volunteer.campaigns.title'))

@section('content')
    <section class="mx-auto max-w-6xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <a href="{{ route('organizations.dashboard', $organization) }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ $organization->name }}</a>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('volunteer.campaigns.title') }}</h1>
                <p class="mt-2 leading-7 text-[#66756e]">{{ __('volunteer.campaigns.intro') }}</p>
            </div>
            <a href="{{ route('organizations.campaigns.create', $organization) }}" class="rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.campaigns.create') }}</a>
        </div>

        <div class="mt-6 grid gap-4">
            @forelse ($campaigns as $campaign)
                <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#6c9b7b]">{{ $campaign->category->label() }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-[#23463b]">{{ $campaign->title }}</h2>
                            <p class="mt-2 text-sm leading-6 text-[#66756e]">{{ $campaign->municipality->localizedName() }}@if ($campaign->report) · {{ $campaign->report->title }}@endif</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="rounded-full bg-[#edf4eb] px-3 py-1.5 text-sm font-medium text-[#355b4c]">{{ $campaign->tasks_count }} {{ __('volunteer.campaigns.task_count') }}</span>
                            <a href="{{ route('organizations.campaigns.show', [$organization, $campaign]) }}" class="rounded-full bg-[#17483d] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.campaigns.show') }}</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-[#cfd9cf] bg-white p-10 text-center text-sm text-[#718078]">{{ __('volunteer.campaigns.empty') }}</div>
            @endforelse
        </div>

        <div class="mt-6">{{ $campaigns->links() }}</div>
    </section>
@endsection
