@extends('layouts.auth')

@section('title', __('volunteer.tasks.title'))

@section('content')
    <section class="mx-auto max-w-5xl">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('volunteer.nav') }}</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('volunteer.tasks.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('volunteer.tasks.intro') }}</p>

        @if ($profile === null)
            <div class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                <p class="text-sm leading-6 text-[#66756e]">{{ __('volunteer.tasks.profile_required') }}</p>
                <a href="{{ route('volunteer.profile') }}" class="mt-4 inline-flex rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.nav') }}</a>
            </div>
        @else
            <div class="mt-6 grid gap-4">
                @forelse ($assignments as $assignment)
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#6c9b7b]">{{ $assignment->task->campaign->organization->name }} · {{ $assignment->task->campaign->municipality->localizedName() }}</p>
                                <h2 class="mt-2 text-xl font-semibold text-[#23463b]">{{ $assignment->task->title }}</h2>
                                <p class="mt-1 text-sm font-medium text-[#52635d]">{{ $assignment->task->campaign->title }}</p>
                                <p class="mt-3 text-sm text-[#718078]">
                                    {{ $assignment->task->starts_at->setTimezone(\App\Models\VolunteerTask::TIMEZONE)->format('d.m.Y H:i') }}
                                    – {{ $assignment->task->ends_at->setTimezone(\App\Models\VolunteerTask::TIMEZONE)->format('d.m.Y H:i') }}
                                </p>
                            </div>
                            <span class="rounded-full bg-[#edf4eb] px-3 py-1.5 text-sm font-semibold text-[#355b4c]">{{ $assignment->status->label() }}</span>
                        </div>

                        @if ($assignment->status === \App\Enums\VolunteerTaskAssignmentStatus::Pending)
                            <div class="mt-5 flex flex-wrap gap-3">
                                @foreach ([\App\Enums\VolunteerTaskAssignmentStatus::Accepted, \App\Enums\VolunteerTaskAssignmentStatus::Declined] as $response)
                                    <form method="POST" action="{{ route('volunteer.assignments.response', $assignment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="response" value="{{ $response->value }}">
                                        <button type="submit" class="{{ $response === \App\Enums\VolunteerTaskAssignmentStatus::Accepted ? 'bg-[#17483d] hover:bg-[#10392f]' : 'bg-[#8b4e37] hover:bg-[#733c2a]' }} rounded-full px-4 py-2.5 text-sm font-semibold text-white transition">
                                            {{ $response === \App\Enums\VolunteerTaskAssignmentStatus::Accepted ? __('volunteer.tasks.accept') : __('volunteer.tasks.decline') }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @endif

                        @if ($assignment->status === \App\Enums\VolunteerTaskAssignmentStatus::Accepted && $assignment->task->status === \App\Enums\VolunteerTaskStatus::Open && $assignment->task->ends_at->isPast())
                            @if ($assignment->hoursSubmission?->status === \App\Enums\VolunteerHoursSubmissionStatus::Rejected)
                                <p class="mt-4 text-sm text-[#8b4e37]">{{ $assignment->hoursSubmission->status->label() }}</p>
                            @endif
                            <form method="POST" action="{{ route('volunteer.assignments.hours', $assignment) }}" class="mt-5 grid gap-4 rounded-2xl bg-[#f5f7f3] p-5 sm:grid-cols-[minmax(8rem,0.5fr)_minmax(12rem,1fr)_auto] sm:items-end">
                                @csrf
                                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                                    {{ __('volunteer.tasks.hours') }}
                                    <input name="hours" value="{{ old('hours') }}" type="number" min="0.01" max="24" step="0.25" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                </label>
                                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                                    {{ __('volunteer.tasks.hours_notes') }}
                                    <input name="notes" value="{{ old('notes') }}" type="text" maxlength="2000" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                </label>
                                <button type="submit" class="rounded-full bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.tasks.submit_hours') }}</button>
                            </form>
                        @elseif ($assignment->status === \App\Enums\VolunteerTaskAssignmentStatus::HoursSubmitted)
                            <p class="mt-5 rounded-xl bg-[#f5f7f3] px-4 py-3 text-sm text-[#52635d]">{{ __('volunteer.tasks.hours_waiting') }}</p>
                        @elseif ($assignment->status === \App\Enums\VolunteerTaskAssignmentStatus::Completed && $assignment->hoursSubmission)
                            <p class="mt-5 rounded-xl bg-[#edf4eb] px-4 py-3 text-sm font-medium text-[#355b4c]">{{ __('volunteer.tasks.approved_hours') }}: {{ number_format((float) $assignment->hoursSubmission->hours, 2) }}</p>
                        @endif
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-[#cfd9cf] bg-white p-10 text-center text-sm text-[#718078]">{{ __('volunteer.tasks.empty') }}</div>
                @endforelse
            </div>

            @if ($assignments instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div class="mt-6">{{ $assignments->links() }}</div>
            @endif
        @endif
    </section>
@endsection
