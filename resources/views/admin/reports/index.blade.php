@extends('admin.layout')

@section('title', __('admin.reports.title'))

@section('content')
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('admin.reports.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('admin.reports.intro') }}</p>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="mt-6 grid gap-4 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm sm:grid-cols-2 xl:grid-cols-3">
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.reports.search') }}
            <input name="search" value="{{ $filters['search'] ?? '' }}" type="search" maxlength="100" placeholder="{{ __('admin.reports.search_placeholder') }}" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.reports.location') }}
            <input name="location" value="{{ $filters['location'] ?? '' }}" type="search" maxlength="100" placeholder="{{ __('admin.reports.location_placeholder') }}" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.reports.category') }}
            <select name="category" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('admin.reports.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->value }}" @selected(($filters['category'] ?? '') === $category->value)>{{ $category->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.reports.status') }}
            <select name="status" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('admin.reports.all_statuses') }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.reports.priority') }}
            <select name="priority" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('admin.reports.all_priorities') }}</option>
                @foreach ($priorities as $priority)
                    <option value="{{ $priority->value }}" @selected(($filters['priority'] ?? '') === $priority->value)>{{ $priority->label() }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex flex-wrap items-end gap-3">
            <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.reports.filter') }}</button>
            <a href="{{ route('admin.reports.index') }}" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#52635d] transition hover:bg-[#f3f6f1]">{{ __('admin.reports.clear') }}</a>
        </div>
    </form>

    <div class="mt-6 overflow-x-auto rounded-3xl border border-[#e1e7df] bg-white shadow-sm">
        <table class="w-full min-w-[72rem] text-left text-sm">
            <thead class="border-b border-[#edf0eb] bg-[#fbfcfa] text-xs uppercase tracking-wide text-[#718078]">
                <tr>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.reports.title_column') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.reports.location_column') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.reports.created_at') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col" colspan="4">{{ __('admin.reports.assignment_and_status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#edf0eb]">
                @forelse ($reports as $report)
                    <tr>
                        <th class="px-5 py-4 align-top" scope="row">
                            <p class="font-semibold text-[#23463b]">{{ $report->title }}</p>
                            <p class="mt-1 text-xs text-[#718078]">{{ $report->category->label() }}</p>
                        </th>
                        <td class="max-w-56 truncate px-5 py-4 align-top text-[#52635d]">{{ $report->address }}</td>
                        <td class="px-5 py-4 align-top text-[#718078]">{{ $report->created_at->format('d.m.Y') }}</td>
                        <td class="px-5 py-4 align-top" colspan="4">
                            <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="flex min-w-[54rem] flex-wrap items-center gap-3">
                                @csrf
                                @method('PATCH')
                                <label class="sr-only" for="municipality-{{ $report->id }}">{{ __('admin.municipalities.title') }}</label>
                                <select id="municipality-{{ $report->id }}" name="municipality_id" class="min-w-44 rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                    <option value="">{{ __('admin.municipalities.unassigned') }}</option>
                                    @foreach ($municipalities as $municipality)
                                        <option value="{{ $municipality->id }}" @selected((int) $report->municipality_id === $municipality->id)>{{ $municipality->localizedName() }}</option>
                                    @endforeach
                                </select>
                                <label class="sr-only" for="status-{{ $report->id }}">{{ __('admin.reports.status') }}</label>
                                <select id="status-{{ $report->id }}" name="status" class="min-w-40 rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected($report->status === $status)>{{ $status->label() }}</option>
                                    @endforeach
                                </select>
                                <label class="sr-only" for="priority-{{ $report->id }}">{{ __('admin.reports.priority') }}</label>
                                <select id="priority-{{ $report->id }}" name="priority" class="min-w-32 rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                    @foreach ($priorities as $priority)
                                        <option value="{{ $priority->value }}" @selected($report->priority === $priority)>{{ $priority->label() }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-xl bg-[#edf4eb] px-4 py-2.5 text-xs font-semibold text-[#355b4c] transition hover:bg-[#dfeadd]">{{ __('admin.reports.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-[#718078]" colspan="7">{{ __('admin.reports.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $reports->links() }}</div>
@endsection
