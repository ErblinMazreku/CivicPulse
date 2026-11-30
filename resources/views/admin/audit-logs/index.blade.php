@extends('admin.layout')

@section('title', __('admin.audit.title'))

@section('content')
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('admin.audit.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('admin.audit.intro') }}</p>
    </div>

    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="mt-6 flex flex-wrap items-end gap-4 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm">
        <label class="grid min-w-64 flex-1 gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.audit.action') }}
            <select name="action" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('admin.audit.all_actions') }}</option>
                @foreach (['user.role_changed', 'user.municipality_changed', 'user.suspended', 'user.reactivated', 'report.updated', 'municipality.created', 'organization.created', 'organization.status_changed', 'organization.profile_updated', 'organization.member_added', 'organization.member_updated'] as $action)
                    <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ __('admin.audit.actions.'.$action) }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.audit.filter') }}</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-3xl border border-[#e1e7df] bg-white shadow-sm">
        <table class="w-full min-w-[60rem] text-left text-sm">
            <thead class="border-b border-[#edf0eb] bg-[#fbfcfa] text-xs uppercase tracking-wide text-[#718078]">
                <tr>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.audit.time') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.audit.actor') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.audit.action') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.audit.target') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.audit.changes') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.audit.ip') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#edf0eb]">
                @forelse ($auditLogs as $auditLog)
                    @php
                        $targetLabel = match (true) {
                            $auditLog->target instanceof \App\Models\User => $auditLog->target->name,
                            $auditLog->target instanceof \App\Models\Report => $auditLog->target->title,
                            default => class_basename($auditLog->target_type).' #'.$auditLog->target_id,
                        };
                    @endphp
                    <tr>
                        <td class="whitespace-nowrap px-5 py-4 text-[#718078]">{{ $auditLog->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-5 py-4 font-medium text-[#355b4c]">{{ $auditLog->actor?->name ?? '—' }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ __('admin.audit.actions.'.$auditLog->action) }}</td>
                        <td class="max-w-56 truncate px-5 py-4 text-[#52635d]">{{ $targetLabel }}</td>
                        <td class="max-w-80 px-5 py-4 text-xs text-[#718078]">{{ json_encode($auditLog->changes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</td>
                        <td class="px-5 py-4 text-[#718078]">{{ $auditLog->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-[#718078]" colspan="6">{{ __('admin.audit.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $auditLogs->links() }}</div>
@endsection
