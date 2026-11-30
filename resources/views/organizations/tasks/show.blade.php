@extends('layouts.auth')

@section('title', $task->title)

@section('content')
    <section class="mx-auto max-w-6xl">
        <a href="{{ route('organizations.campaigns.show', [$organization, $campaign]) }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ $campaign->title }}</a>
        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#6c9b7b]">{{ $task->status->label() }} · {{ $campaign->municipality->localizedName() }}</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#173c35]">{{ $task->title }}</h1>
                <p class="mt-3 max-w-3xl whitespace-pre-line leading-7 text-[#66756e]">{{ $task->description }}</p>
                <p class="mt-3 text-sm text-[#718078]">{{ $task->starts_at->setTimezone(\App\Models\VolunteerTask::TIMEZONE)->format('d.m.Y H:i') }} – {{ $task->ends_at->setTimezone(\App\Models\VolunteerTask::TIMEZONE)->format('d.m.Y H:i') }}</p>
                <p class="mt-2 text-sm text-[#718078]">{{ __('volunteer.task_management.required_skills') }}: {{ $task->skills->map(fn ($skill): string => $skill->label())->join(', ') ?: __('volunteer.task_management.empty_skills') }}</p>
            </div>
            <div class="rounded-2xl bg-[#edf4eb] px-5 py-4 text-sm text-[#355b4c]">
                <p class="font-semibold">{{ __('volunteer.task_management.capacity') }}</p>
                <p class="mt-1">{{ $task->occupied_places_count }} / {{ $task->capacity }}</p>
            </div>
        </div>

        @if ($task->status === \App\Enums\VolunteerTaskStatus::Open)
            <form method="POST" action="{{ route('organizations.campaigns.tasks.status.update', [$organization, $campaign, $task]) }}" class="mt-6 flex flex-wrap items-end gap-3 rounded-2xl border border-[#e1e7df] bg-white p-5">
                @csrf
                @method('PATCH')
                <label class="grid min-w-56 gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('volunteer.task_management.status') }}
                    <select name="status" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status->value }}">{{ __('volunteer.task_management.'.$status->value) }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.task_management.change_status') }}</button>
            </form>
        @endif

        <section class="mt-8">
            <div>
                <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.task_management.recommended_volunteers') }}</h2>
                <p class="mt-2 text-sm leading-6 text-[#718078]">{{ __('volunteer.task_management.recommendation_help') }} {{ __('volunteer.task_management.distance_proxy') }}</p>
            </div>
            <div class="mt-4 grid gap-4">
                @forelse ($recommendations as $recommendation)
                    @php($profile = $recommendation['profile'])
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-lg font-semibold text-[#23463b]">{{ $profile->user->name }}</h3>
                                    <span class="rounded-full bg-[#edf4eb] px-3 py-1 text-sm font-semibold text-[#315d41]">{{ __('volunteer.task_management.score') }}: {{ number_format($recommendation['score'], 1) }}%</span>
                                </div>
                                <p class="mt-2 text-sm text-[#718078]">{{ __('volunteer.task_management.service_areas') }}: {{ $profile->municipalities->pluck('name')->join(', ') ?: '—' }}</p>
                                <dl class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($recommendation['breakdown'] as $criterion => $score)
                                        <div class="rounded-xl bg-[#f5f7f3] px-3 py-2 text-xs">
                                            <dt class="font-medium text-[#718078]">{{ __('volunteer.task_management.score_parts.'.$criterion) }}</dt>
                                            <dd class="mt-1 font-semibold text-[#355b4c]">{{ number_format($score, 1) }}%</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                            <form method="POST" action="{{ route('organizations.campaigns.tasks.assignments.store', [$organization, $campaign, $task]) }}">
                                @csrf
                                <input type="hidden" name="volunteer_profile_id" value="{{ $profile->id }}">
                                <button type="submit" class="rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.task_management.assign') }}</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-[#cfd9cf] bg-white p-8 text-center text-sm text-[#718078]">{{ __('volunteer.task_management.no_candidates') }}</div>
                @endforelse
            </div>
        </section>

        <section class="mt-8">
            <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.task_management.assignments') }}</h2>
            <div class="mt-4 grid gap-4">
                @forelse ($task->assignments as $assignment)
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-[#23463b]">{{ $assignment->volunteerProfile->user->name }}</h3>
                                <p class="mt-1 text-sm text-[#718078]">{{ $assignment->status->label() }} · {{ __('volunteer.task_management.score') }}: {{ $assignment->recommendation_score === null ? '—' : number_format((float) $assignment->recommendation_score, 1).'%' }}</p>
                            </div>
                            @if ($assignment->hoursSubmission)
                                <div class="text-sm text-[#52635d]">
                                    <p>{{ __('volunteer.task_management.claimed_hours') }}: {{ number_format((float) $assignment->hoursSubmission->hours, 2) }}</p>
                                    <p class="mt-1">{{ $assignment->hoursSubmission->status->label() }}</p>
                                    @if ($assignment->hoursSubmission->notes)
                                        <p class="mt-2 max-w-xl whitespace-pre-line text-[#718078]">{{ $assignment->hoursSubmission->notes }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if ($assignment->status === \App\Enums\VolunteerTaskAssignmentStatus::HoursSubmitted && $assignment->hoursSubmission?->status === \App\Enums\VolunteerHoursSubmissionStatus::Pending)
                            <div class="mt-5 flex flex-wrap gap-3">
                                @foreach ([\App\Enums\VolunteerHoursSubmissionStatus::Approved, \App\Enums\VolunteerHoursSubmissionStatus::Rejected] as $decision)
                                    <form method="POST" action="{{ route('organizations.campaigns.tasks.assignments.hours.review', [$organization, $campaign, $task, $assignment]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="decision" value="{{ $decision->value }}">
                                        <button type="submit" class="{{ $decision === \App\Enums\VolunteerHoursSubmissionStatus::Approved ? 'bg-[#17483d] hover:bg-[#10392f]' : 'bg-[#8b4e37] hover:bg-[#733c2a]' }} rounded-full px-4 py-2.5 text-sm font-semibold text-white transition">
                                            {{ $decision === \App\Enums\VolunteerHoursSubmissionStatus::Approved ? __('volunteer.task_management.approve_hours') : __('volunteer.task_management.reject_hours') }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-[#cfd9cf] bg-white p-8 text-center text-sm text-[#718078]">{{ __('volunteer.task_management.no_assignments') }}</div>
                @endforelse
            </div>
        </section>
    </section>
@endsection
