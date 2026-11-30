@extends('layouts.auth')

@section('title', __('municipality.dashboard.title'))

@section('content')
    <section class="mx-auto max-w-6xl">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('municipality.dashboard.eyebrow') }}</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">{{ __('municipality.dashboard.title') }}</h1>
        @if ($municipality)
            <p class="mt-2 leading-7 text-[#66756e]">{{ $municipality->name }} — {{ __('municipality.dashboard.intro') }}</p>
        @else
            <p class="mt-2 leading-7 text-[#66756e]">{{ __('municipality.dashboard.intro') }}</p>
            <p class="mt-5 rounded-2xl border border-[#e9c9c4] bg-[#fff3f1] px-5 py-4 text-sm leading-6 text-[#8b3c32]" role="alert">
                {{ __('municipality.dashboard.unassigned') }}
            </p>
        @endif

        <section class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('municipality.dashboard.title') }}">
            @foreach ([
                'total_reports' => __('municipality.dashboard.total_reports'),
                'open_reports' => __('municipality.dashboard.open_reports'),
                'in_progress_reports' => __('municipality.dashboard.in_progress_reports'),
                'resolved_reports' => __('municipality.dashboard.resolved_reports'),
            ] as $key => $label)
                <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-[#718078]">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ number_format($metrics[$key]) }}</p>
                </article>
            @endforeach
        </section>

        <section class="mt-8 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm sm:p-7">
            <div>
                <h2 class="text-xl font-semibold text-[#23463b]">{{ __('municipality.reports.title') }}</h2>
                <p class="mt-1 text-sm leading-6 text-[#718078]">{{ __('municipality.reports.intro') }}</p>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[62rem] text-left text-sm">
                    <thead class="border-b border-[#edf0eb] text-xs uppercase tracking-wide text-[#718078]">
                        <tr>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('municipality.reports.report') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('municipality.reports.location') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('municipality.reports.priority') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('municipality.reports.status') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('municipality.reports.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0eb]">
                        @forelse ($reports as $report)
                            <tr>
                                <th class="max-w-56 px-3 py-4 align-top font-medium text-[#355b4c]" scope="row">
                                    <a href="{{ route('reports.show', $report) }}" class="hover:text-[#17483d]">{{ $report->title }}</a>
                                    <span class="mt-1 block text-xs font-normal text-[#718078]">{{ $report->category->label() }}</span>
                                </th>
                                <td class="max-w-48 truncate px-3 py-4 align-top text-[#52635d]">{{ $report->address }}</td>
                                <td class="px-3 py-4 align-top text-[#52635d]">{{ $report->priority->label() }}</td>
                                <td class="px-3 py-4 align-top text-[#52635d]">{{ $report->status->label() }}</td>
                                <td class="px-3 py-4 align-top">
                                    <form method="POST" action="{{ route('municipality.reports.status.update', $report) }}" class="flex min-w-64 items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="status-{{ $report->id }}">{{ __('municipality.reports.status') }}</label>
                                        <select id="status-{{ $report->id }}" name="status" class="min-w-40 rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status->value }}" @selected($report->status === $status)>{{ $status->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded-xl bg-[#edf4eb] px-3 py-2.5 text-xs font-semibold text-[#355b4c] transition hover:bg-[#dfeadd]">{{ __('municipality.reports.save') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-10 text-center text-[#718078]" colspan="5">{{ __('municipality.reports.empty') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $reports->links() }}</div>
        </section>
    </section>
@endsection
