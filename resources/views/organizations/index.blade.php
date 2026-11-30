@extends('layouts.auth')

@section('title', __('organizations.index.title'))

@section('content')
    <section class="mx-auto max-w-6xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('organizations.index.title') }}</h1>
                <p class="mt-2 leading-7 text-[#66756e]">{{ __('organizations.index.intro') }}</p>
            </div>
            <a href="{{ route('organizations.apply') }}" class="inline-flex w-fit rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('organizations.index.apply') }}</a>
        </div>

        <div class="mt-7 grid gap-4">
            @forelse ($organizations as $organization)
                @php
                    $isOrganizationAdmin = $organization->status === \App\Enums\OrganizationStatus::Verified
                        && $organization->memberships->contains(fn ($membership): bool => $membership->role === \App\Enums\OrganizationMembershipRole::Admin
                            && $membership->status === \App\Enums\OrganizationMembershipStatus::Active);
                @endphp
                <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('organizations.index.application_status') }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-[#23463b]">{{ $organization->name }}</h2>
                            <p class="mt-2 text-sm font-medium text-[#52635d]">{{ $organization->status->label() }}</p>
                        </div>
                        @if ($isOrganizationAdmin)
                            <a href="{{ route('organizations.dashboard', $organization) }}" class="inline-flex w-fit rounded-full bg-[#edf4eb] px-4 py-2.5 text-sm font-semibold text-[#355b4c] transition hover:bg-[#dfeadd]">{{ __('organizations.index.dashboard') }}</a>
                        @endif
                    </div>

                    <div class="mt-5 grid gap-4 border-t border-[#edf0eb] pt-5 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('organizations.index.service_areas') }}</p>
                            <p class="mt-2 text-sm text-[#52635d]">{{ $organization->municipalities->pluck('name')->join(', ') ?: '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('organizations.index.active_members') }}</p>
                            <p class="mt-2 text-sm text-[#52635d]">{{ number_format($organization->active_members_count) }}</p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-[#cfd9cf] bg-white p-10 text-center text-[#718078]">{{ __('organizations.index.empty') }}</div>
            @endforelse
        </div>

        <div class="mt-6">{{ $organizations->links() }}</div>
    </section>
@endsection
