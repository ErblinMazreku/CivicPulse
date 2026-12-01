@extends('admin.layout')

@section('title', __('admin.dashboard.title'))

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('admin.title') }}</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('admin.dashboard.title') }}</h1>
            <p class="mt-2 leading-7 text-[#66756e]">{{ __('admin.dashboard.intro') }}</p>
        </div>
    </div>

    @php
        $metricLabels = [
            'users' => __('admin.dashboard.total_users'),
            'organizations' => __('admin.dashboard.total_organizations'),
            'pending_applications' => __('admin.dashboard.pending_applications'),
            'volunteers' => __('admin.dashboard.active_volunteers'),
            'reports' => __('admin.dashboard.total_reports'),
            'open_reports' => __('admin.dashboard.open_reports'),
            'resolved_reports' => __('admin.dashboard.resolved_reports'),
        ];
    @endphp

    <section class="cp-stagger mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="{{ __('admin.title') }}">
        @foreach ($metricLabels as $key => $label)
            <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-[#718078]">{{ $label }}</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]" data-count-up="{{ $metrics[$key] }}">{{ number_format($metrics[$key]) }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.dashboard.quick_actions_title') }}</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-[#e1e7df] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                <span class="block font-semibold text-[#23463b]">{{ __('admin.dashboard.manage_users') }}</span>
                <span class="mt-1 block text-sm text-[#718078]">{{ __('admin.dashboard.manage_users_description') }}</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="rounded-2xl border border-[#e1e7df] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                <span class="block font-semibold text-[#23463b]">{{ __('admin.dashboard.manage_reports') }}</span>
                <span class="mt-1 block text-sm text-[#718078]">{{ __('admin.dashboard.manage_reports_description') }}</span>
            </a>
            <a href="{{ route('admin.municipalities.index') }}" class="rounded-2xl border border-[#e1e7df] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                <span class="block font-semibold text-[#23463b]">{{ __('admin.dashboard.manage_municipalities') }}</span>
                <span class="mt-1 block text-sm text-[#718078]">{{ __('admin.dashboard.manage_municipalities_description') }}</span>
            </a>
            <a href="{{ route('admin.organizations.index') }}" class="rounded-2xl border border-[#e1e7df] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                <span class="block font-semibold text-[#23463b]">{{ __('admin.dashboard.manage_organizations') }}</span>
                <span class="mt-1 block text-sm text-[#718078]">{{ __('admin.dashboard.manage_organizations_description') }}</span>
            </a>
            <a href="{{ route('admin.volunteers.index') }}" class="rounded-2xl border border-[#e1e7df] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                <span class="block font-semibold text-[#23463b]">{{ __('admin.dashboard.manage_volunteers') }}</span>
                <span class="mt-1 block text-sm text-[#718078]">{{ __('admin.dashboard.manage_volunteers_description') }}</span>
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="rounded-2xl border border-[#e1e7df] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">
                <span class="block font-semibold text-[#23463b]">{{ __('admin.dashboard.view_audit_log') }}</span>
                <span class="mt-1 block text-sm text-[#718078]">{{ __('admin.dashboard.view_audit_log_description') }}</span>
            </a>
        </div>
    </section>

    <section class="mt-8 grid gap-5 xl:grid-cols-2">
        <article class="min-w-0 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.dashboard.recent_users_title') }}</h2>
                <a href="{{ route('admin.users.index') }}" class="shrink-0 text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">{{ __('admin.dashboard.view_all') }}</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[36rem] text-left text-sm">
                    <thead class="border-b border-[#edf0eb] text-xs uppercase tracking-wide text-[#718078]">
                        <tr>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.users.name') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.users.email') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.users.role') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.users.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0eb]">
                        @forelse ($recentUsers as $recentUser)
                            <tr>
                                <th class="px-3 py-3 font-medium text-[#355b4c]" scope="row">{{ $recentUser->name }}</th>
                                <td class="px-3 py-3 text-[#52635d]">{{ $recentUser->email }}</td>
                                <td class="px-3 py-3 text-[#52635d]">{{ $recentUser->role->label() }}</td>
                                <td class="px-3 py-3">
                                    <a href="{{ route('admin.users.show', $recentUser) }}" class="font-semibold text-[#3d755e] hover:text-[#17483d]">{{ __('admin.users.view') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-6 text-center text-[#718078]" colspan="4">{{ __('admin.dashboard.no_recent_users') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="min-w-0 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.dashboard.recent_reports_title') }}</h2>
                <a href="{{ route('admin.reports.index') }}" class="shrink-0 text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">{{ __('admin.dashboard.view_all') }}</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[36rem] text-left text-sm">
                    <thead class="border-b border-[#edf0eb] text-xs uppercase tracking-wide text-[#718078]">
                        <tr>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.reports.title_column') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.reports.location_column') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.reports.status') }}</th>
                            <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.users.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0eb]">
                        @forelse ($recentReports as $recentReport)
                            <tr>
                                <th class="max-w-48 px-3 py-3 font-medium text-[#355b4c]" scope="row">
                                    <a href="{{ route('reports.show', $recentReport) }}" class="hover:text-[#17483d]">{{ $recentReport->title }}</a>
                                    <span class="mt-1 block text-xs font-normal text-[#718078]">{{ $recentReport->category->label() }}</span>
                                </th>
                                <td class="max-w-40 truncate px-3 py-3 text-[#52635d]">{{ $recentReport->address }}</td>
                                <td class="px-3 py-3 text-[#52635d]">{{ $recentReport->status->label() }}</td>
                                <td class="px-3 py-3">
                                    <a href="{{ route('admin.reports.index') }}" class="font-semibold text-[#3d755e] hover:text-[#17483d]">{{ __('admin.dashboard.manage_reports') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-6 text-center text-[#718078]" colspan="4">{{ __('admin.dashboard.no_recent_reports') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="mt-8 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <div>
            <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.dashboard.monthly_title') }}</h2>
        </div>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full min-w-[32rem] text-left text-sm">
                <thead class="border-b border-[#edf0eb] text-xs uppercase tracking-wide text-[#718078]">
                    <tr>
                        <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.dashboard.month') }}</th>
                        <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.dashboard.new_users') }}</th>
                        <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.dashboard.new_reports') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#edf0eb]">
                    @foreach ($monthlyActivity as $month)
                        <tr>
                            <th class="px-3 py-4 font-medium text-[#355b4c]" scope="row">{{ $month['label'] }}</th>
                            <td class="px-3 py-4 text-[#52635d]">{{ number_format($month['users']) }}</td>
                            <td class="px-3 py-4 text-[#52635d]">{{ number_format($month['reports']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-5 rounded-2xl bg-[#f3f6f1] px-4 py-3 text-sm leading-6 text-[#66756e]">
            {{ __('admin.dashboard.future_modules') }}
        </p>
    </section>
@endsection
