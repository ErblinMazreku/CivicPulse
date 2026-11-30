@extends('admin.layout')

@section('title', __('admin.organizations.title'))

@section('content')
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('admin.organizations.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('admin.organizations.intro') }}</p>
    </div>

    <form method="GET" action="{{ route('admin.organizations.index') }}" class="mt-6 grid gap-4 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm sm:grid-cols-2 xl:grid-cols-3">
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.organizations.search') }}
            <input name="search" value="{{ $filters['search'] ?? '' }}" type="search" maxlength="100" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.organizations.status') }}
            <select name="status" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('admin.organizations.all_statuses') }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex flex-wrap items-end gap-3">
            <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.organizations.filter') }}</button>
            <a href="{{ route('admin.organizations.index') }}" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#52635d] transition hover:bg-[#f3f6f1]">{{ __('admin.organizations.clear') }}</a>
        </div>
    </form>

    <div class="mt-6 overflow-x-auto rounded-3xl border border-[#e1e7df] bg-white shadow-sm">
        <table class="w-full min-w-[68rem] text-left text-sm">
            <thead class="border-b border-[#edf0eb] bg-[#fbfcfa] text-xs uppercase tracking-wide text-[#718078]">
                <tr>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.organizations.name') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.organizations.applicant') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.organizations.service_areas') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.organizations.members') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.organizations.status') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.organizations.created_at') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.organizations.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#edf0eb]">
                @forelse ($organizations as $organization)
                    <tr>
                        <th class="px-5 py-4 font-semibold text-[#23463b]" scope="row">{{ $organization->name }}</th>
                        <td class="px-5 py-4 text-[#52635d]">
                            {{ $organization->applicant?->name ?? '—' }}
                            <span class="mt-1 block text-xs text-[#718078]">{{ $organization->applicant?->email ?? '—' }}</span>
                        </td>
                        <td class="max-w-56 px-5 py-4 text-[#52635d]">{{ $organization->municipalities->pluck('name')->join(', ') ?: '—' }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ number_format($organization->active_members_count) }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ $organization->status->label() }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-[#718078]">{{ $organization->created_at->format('d.m.Y') }}</td>
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.organizations.show', $organization) }}" class="font-semibold text-[#3d755e] hover:text-[#17483d]">{{ __('admin.organizations.view') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-[#718078]" colspan="7">{{ __('admin.organizations.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $organizations->links() }}</div>
@endsection
