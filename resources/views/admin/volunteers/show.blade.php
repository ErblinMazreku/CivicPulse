<div>
    <!-- Very little is needed to make a happy life. - Marcus Aurelius -->
</div>
@extends('admin.layout')

@section('title', $profile->user->name)

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('admin.volunteers.index') }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ __('volunteer.admin.title') }}</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ $profile->user->name }}</h1>
            <p class="mt-2 text-sm text-[#718078]">{{ $profile->status->label() }}</p>
        </div>
    </div>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.admin.profile_title') }}</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.email') }}</dt>
                <dd class="mt-2 text-[#355b4c]">{{ $profile->user->email }}</dd>
                <dd class="mt-1 text-sm text-[#718078]">{{ $profile->user->hasVerifiedEmail() ? __('volunteer.admin.email_verified') : __('volunteer.admin.email_unverified') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.contact_phone') }}</dt>
                <dd class="mt-2 text-[#355b4c]">{{ $profile->contact_phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.account_active') }}</dt>
                <dd class="mt-2 text-[#355b4c]">{{ $profile->user->is_active ? __('volunteer.admin.account_active') : __('volunteer.admin.account_inactive') }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.bio') }}</dt>
                <dd class="mt-2 whitespace-pre-line leading-7 text-[#52635d]">{{ $profile->bio ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.service_areas') }}</dt>
                <dd class="mt-2 text-[#52635d]">{{ $profile->municipalities->pluck('name')->join(', ') ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.service_categories') }}</dt>
                <dd class="mt-2 text-[#52635d]">{{ collect($profile->service_categories ?? [])->map(fn (string $category): string => __('volunteer.categories.'.$category))->join(', ') ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.catalog_skills') }}</dt>
                <dd class="mt-2 text-[#52635d]">{{ $profile->skills->map(fn ($skill): string => $skill->label())->join(', ') ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.custom_skills') }}</dt>
                <dd class="mt-2 text-[#52635d]">{{ collect($profile->custom_skills ?? [])->join(', ') ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.availability') }}</dt>
                @if ($profile->availabilitySlots->isNotEmpty())
                    <ul class="mt-2 grid gap-2 sm:grid-cols-2">
                        @foreach ($profile->availabilitySlots as $slot)
                            <li class="rounded-xl bg-[#f3f6f1] px-4 py-3 text-sm text-[#52635d]">
                                {{ $days[$slot->day_of_week] ?? '—' }}:
                                {{ substr((string) $slot->start_time, 0, 5) }}–{{ substr((string) $slot->end_time, 0, 5) }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <dd class="mt-2 text-sm text-[#718078]">{{ __('volunteer.admin.no_availability') }}</dd>
                @endif
            </div>
            @if ($profile->reviewed_at)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.reviewed_by') }}</dt>
                    <dd class="mt-2 text-[#355b4c]">{{ $profile->reviewedBy?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('volunteer.admin.reviewed_at') }}</dt>
                    <dd class="mt-2 text-[#355b4c]">{{ $profile->reviewed_at->format('d.m.Y H:i') }}</dd>
                </div>
            @endif
        </dl>
    </section>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.admin.review_title') }}</h2>
        @if ($statusOptions !== [])
            <form method="POST" action="{{ route('admin.volunteers.status.update', $profile) }}" class="mt-5 flex flex-wrap items-end gap-3">
                @csrf
                @method('PATCH')
                <label class="grid min-w-56 gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('volunteer.admin.status') }}
                    <select name="status" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.admin.save_status') }}</button>
            </form>
        @else
            <p class="mt-3 text-sm text-[#718078]">{{ __('volunteer.admin.no_transitions') }}</p>
        @endif
    </section>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.admin.activity_title') }}</h2>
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
                <p class="py-4 text-sm text-[#718078]">{{ __('volunteer.admin.activity_empty') }}</p>
            @endforelse
        </div>
    </section>
@endsection
