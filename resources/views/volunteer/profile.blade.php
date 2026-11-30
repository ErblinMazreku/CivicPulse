<div>
    <!-- Simplicity is the consequence of refined emotions. - Jean D'Alembert -->
</div>
@extends('layouts.auth')

@section('title', __('volunteer.profile.title'))

@section('content')
    <section class="mx-auto max-w-4xl">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('auth.nav.dashboard') }}</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('volunteer.profile.title') }}</h1>
            <p class="mt-2 leading-7 text-[#66756e]">{{ __('volunteer.profile.intro') }}</p>
        </div>

        @if ($profile)
            @php
                $statusMessage = match ($profile->status) {
                    \App\Enums\VolunteerProfileStatus::Pending => __('volunteer.profile.pending_notice'),
                    \App\Enums\VolunteerProfileStatus::Verified => __('volunteer.profile.verified_notice'),
                    \App\Enums\VolunteerProfileStatus::Rejected => __('volunteer.profile.rejected_notice'),
                    \App\Enums\VolunteerProfileStatus::Suspended => __('volunteer.profile.suspended_notice'),
                };
            @endphp
            <div class="mt-6 rounded-2xl border border-[#dce4da] bg-white px-5 py-4" role="status">
                <p class="font-semibold text-[#355b4c]">
                    {{ __('volunteer.profile.status_title') }}:
                    <span class="font-medium">{{ $profile->status->label() }}</span>
                </p>
                <p class="mt-1 text-sm leading-6 text-[#66756e]">{{ $statusMessage }}</p>
            </div>
            @if ($profile->status === \App\Enums\VolunteerProfileStatus::Verified)
                <a href="{{ route('volunteer.assignments.index') }}" class="mt-4 inline-flex rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.tasks.nav') }}</a>
            @endif
        @endif

        @if ($profile?->status === \App\Enums\VolunteerProfileStatus::Suspended)
            <div class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 text-sm leading-6 text-[#66756e]">
                {{ __('volunteer.profile.suspended_notice') }}
            </div>
        @else
            @php
                $selectedMunicipalityIds = array_map(
                    'intval',
                    old('municipality_ids', $profile?->municipalities->pluck('id')->all() ?? []),
                );
                $selectedSkillIds = array_map(
                    'intval',
                    old('skill_ids', $profile?->skills->pluck('id')->all() ?? []),
                );
                $selectedCategories = old('service_categories', $profile?->service_categories ?? []);
                $availabilityByDay = ($profile?->availabilitySlots ?? collect())->keyBy('day_of_week');
            @endphp

            <form method="POST" action="{{ $profile ? route('volunteer.profile.update') : route('volunteer.profile.store') }}" class="mt-6 grid gap-6">
                @csrf
                @if ($profile)
                    @method('PUT')
                @endif

                <section class="grid gap-5 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
                    <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                        {{ __('volunteer.profile.bio') }}
                        <textarea name="bio" rows="4" maxlength="2000" placeholder="{{ __('volunteer.profile.bio_placeholder') }}" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">{{ old('bio', $profile?->bio) }}</textarea>
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                        {{ __('volunteer.profile.contact_phone') }}
                        <input name="contact_phone" value="{{ old('contact_phone', $profile?->contact_phone) }}" type="tel" maxlength="32" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                    </label>
                </section>

                <section class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.profile.service_categories') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-[#718078]">{{ __('volunteer.profile.service_categories_help') }}</p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($categories as $category)
                            <label class="flex items-center gap-3 rounded-xl border border-[#edf0eb] px-4 py-3 text-sm text-[#52635d]">
                                <input type="checkbox" name="service_categories[]" value="{{ $category->value }}" @checked(in_array($category->value, $selectedCategories, true)) class="rounded border-[#b8c8b7] text-[#315d41] focus:ring-[#4c8069]">
                                <span>{{ $category->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.profile.service_areas') }}</h2>
                    @if ($municipalities->isEmpty())
                        <p class="mt-3 text-sm leading-6 text-[#718078]">{{ __('volunteer.profile.no_municipalities') }}</p>
                    @else
                        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($municipalities as $municipality)
                                <label class="flex items-center gap-3 rounded-xl border border-[#edf0eb] px-4 py-3 text-sm text-[#52635d]">
                                    <input type="checkbox" name="municipality_ids[]" value="{{ $municipality->id }}" @checked(in_array($municipality->id, $selectedMunicipalityIds, true)) class="rounded border-[#b8c8b7] text-[#315d41] focus:ring-[#4c8069]">
                                    <span>{{ $municipality->localizedName() }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.skills.catalog_title') }}</h2>
                    @if ($skills->isEmpty())
                        <p class="mt-3 text-sm text-[#718078]">{{ __('volunteer.profile.no_catalog_skills') }}</p>
                    @else
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($skills as $skill)
                                <label class="flex items-center gap-3 rounded-xl border border-[#edf0eb] px-4 py-3 text-sm text-[#52635d]">
                                    <input type="checkbox" name="skill_ids[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkillIds, true)) class="rounded border-[#b8c8b7] text-[#315d41] focus:ring-[#4c8069]">
                                    <span>{{ $skill->label() }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <label class="mt-6 grid gap-2 text-sm font-medium text-[#52635d]">
                        {{ __('volunteer.skills.custom_title') }}
                        <textarea name="custom_skills" rows="3" maxlength="1000" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">{{ old('custom_skills', implode("\n", $profile?->custom_skills ?? [])) }}</textarea>
                        <span class="text-xs font-normal text-[#718078]">{{ __('volunteer.skills.custom_help') }}</span>
                    </label>
                </section>

                <section class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
                    <div>
                        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.profile.availability') }}</h2>
                        <p class="mt-2 text-sm text-[#718078]">{{ __('volunteer.profile.availability_help') }}</p>
                    </div>
                    <div class="mt-4 grid gap-3">
                        @foreach ($days as $dayNumber => $dayLabel)
                            @php
                                $slot = $availabilityByDay->get($dayNumber);
                            @endphp
                            <div class="grid items-center gap-3 rounded-xl border border-[#edf0eb] p-4 sm:grid-cols-[minmax(8rem,1fr)_minmax(8rem,0.7fr)_minmax(8rem,0.7fr)]">
                                <input type="hidden" name="availability[{{ $dayNumber }}][day_of_week]" value="{{ $dayNumber }}">
                                <span class="text-sm font-medium text-[#52635d]">{{ $dayLabel }}</span>
                                <label class="grid gap-1 text-xs text-[#718078]">
                                    {{ __('volunteer.profile.start_time') }}
                                    <input type="time" name="availability[{{ $dayNumber }}][start_time]" value="{{ old('availability.'.$dayNumber.'.start_time', $slot ? substr((string) $slot->start_time, 0, 5) : '') }}" class="rounded-lg border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                </label>
                                <label class="grid gap-1 text-xs text-[#718078]">
                                    {{ __('volunteer.profile.end_time') }}
                                    <input type="time" name="availability[{{ $dayNumber }}][end_time]" value="{{ old('availability.'.$dayNumber.'.end_time', $slot ? substr((string) $slot->end_time, 0, 5) : '') }}" class="rounded-lg border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                </label>
                            </div>
                        @endforeach
                    </div>
                </section>

                <div class="flex justify-end">
                    <button type="submit" @disabled($municipalities->isEmpty()) class="rounded-xl bg-[#17483d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f] disabled:cursor-not-allowed disabled:opacity-50">
                        {{ $profile ? __('volunteer.profile.save') : __('volunteer.profile.submit') }}
                    </button>
                </div>
            </form>
        @endif
    </section>
@endsection
