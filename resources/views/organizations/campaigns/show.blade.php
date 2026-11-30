@extends('layouts.auth')

@section('title', $campaign->title)

@section('content')
    <section class="mx-auto max-w-6xl">
        <a href="{{ route('organizations.campaigns.index', $organization) }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ __('volunteer.campaigns.back') }}</a>
        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#6c9b7b]">{{ $campaign->category->label() }} · {{ $campaign->municipality->localizedName() }}</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#173c35]">{{ $campaign->title }}</h1>
                <p class="mt-3 max-w-3xl whitespace-pre-line leading-7 text-[#66756e]">{{ $campaign->description }}</p>
            </div>
        </div>

        <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.campaigns.linked_report') }}</h2>
            @if ($campaign->report)
                <a href="{{ route('reports.show', $campaign->report) }}" class="mt-3 inline-flex font-semibold text-[#315d41] hover:text-[#17483d]">{{ $campaign->report->title }} &rarr;</a>
            @else
                <p class="mt-3 text-sm text-[#718078]">{{ __('volunteer.campaigns.no_linked_report') }}</p>
            @endif
        </section>

        <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.task_management.new_title') }}</h2>
            <p class="mt-2 text-sm leading-6 text-[#718078]">{{ __('volunteer.task_management.schedule_help') }}</p>
            <form method="POST" action="{{ route('organizations.campaigns.tasks.store', [$organization, $campaign]) }}" class="mt-5 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('volunteer.task_management.title') }}
                    <input name="title" value="{{ old('title') }}" type="text" maxlength="180" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                </label>
                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('volunteer.task_management.description') }}
                    <textarea name="description" rows="3" maxlength="5000" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">{{ old('description') }}</textarea>
                </label>
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                        {{ __('volunteer.task_management.starts_at') }}
                        <input name="starts_at" value="{{ old('starts_at', now(\App\Models\VolunteerTask::TIMEZONE)->addDay()->setTime(9, 0)->format('Y-m-d\TH:i')) }}" type="datetime-local" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                        {{ __('volunteer.task_management.ends_at') }}
                        <input name="ends_at" value="{{ old('ends_at', now(\App\Models\VolunteerTask::TIMEZONE)->addDay()->setTime(12, 0)->format('Y-m-d\TH:i')) }}" type="datetime-local" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                    </label>
                </div>
                <label class="grid max-w-xs gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('volunteer.task_management.capacity') }}
                    <input name="capacity" value="{{ old('capacity', 3) }}" type="number" min="1" max="50" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                </label>
                <fieldset class="grid gap-3">
                    <legend class="text-sm font-medium text-[#52635d]">{{ __('volunteer.task_management.required_skills') }}</legend>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($skills as $skill)
                            <label class="flex items-center gap-3 rounded-xl border border-[#edf0eb] px-4 py-3 text-sm text-[#52635d]">
                                <input type="checkbox" name="skill_ids[]" value="{{ $skill->id }}" @checked(in_array((string) $skill->id, array_map('strval', old('skill_ids', [])), true)) class="rounded border-[#b8c8b7] text-[#315d41] focus:ring-[#4c8069]">
                                <span>{{ $skill->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if ($skills->isEmpty())
                        <p class="text-sm text-[#718078]">{{ __('volunteer.task_management.empty_skills') }}</p>
                    @endif
                </fieldset>
                <button type="submit" class="w-fit rounded-full bg-[#17483d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.task_management.create_submit') }}</button>
            </form>
        </section>

        <section class="mt-6">
            <h2 class="text-xl font-semibold text-[#23463b]">{{ __('volunteer.campaigns.tasks') }}</h2>
            <div class="mt-4 grid gap-4">
                @forelse ($campaign->tasks as $task)
                    <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#6c9b7b]">{{ $task->status->label() }}</p>
                                <h3 class="mt-2 text-lg font-semibold text-[#23463b]">{{ $task->title }}</h3>
                                <p class="mt-2 text-sm text-[#718078]">
                                    {{ $task->starts_at->setTimezone(\App\Models\VolunteerTask::TIMEZONE)->format('d.m.Y H:i') }}
                                    – {{ $task->ends_at->setTimezone(\App\Models\VolunteerTask::TIMEZONE)->format('H:i') }}
                                    · {{ $task->occupied_places_count }}/{{ $task->capacity }}
                                </p>
                                <p class="mt-2 text-sm text-[#718078]">{{ $task->skills->map(fn ($skill): string => $skill->label())->join(', ') ?: __('volunteer.task_management.empty_skills') }}</p>
                            </div>
                            <a href="{{ route('organizations.campaigns.tasks.show', [$organization, $campaign, $task]) }}" class="rounded-full bg-[#17483d] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.campaigns.show') }}</a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-[#cfd9cf] bg-white p-8 text-center text-sm text-[#718078]">{{ __('volunteer.campaigns.no_tasks') }}</div>
                @endforelse
            </div>
        </section>
    </section>
@endsection
