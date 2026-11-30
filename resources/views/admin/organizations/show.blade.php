@extends('admin.layout')

@section('title', $organization->name)

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('admin.organizations.index') }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ __('admin.organizations.title') }}</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ $organization->name }}</h1>
            <p class="mt-2 text-sm text-[#718078]">{{ $organization->status->label() }}</p>
        </div>
    </div>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.organizations.profile_title') }}</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.applicant') }}</dt>
                <dd class="mt-2 font-semibold text-[#355b4c]">{{ $organization->applicant?->name ?? '—' }}</dd>
                <dd class="mt-1 text-sm text-[#52635d]">{{ $organization->applicant?->email ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.contact_email') }}</dt>
                <dd class="mt-2 text-[#355b4c]">{{ $organization->contact_email }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.contact_phone') }}</dt>
                <dd class="mt-2 text-[#355b4c]">{{ $organization->contact_phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.website') }}</dt>
                <dd class="mt-2 break-all text-[#355b4c]">{{ $organization->website ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.description') }}</dt>
                <dd class="mt-2 whitespace-pre-line leading-7 text-[#52635d]">{{ $organization->description }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.service_areas') }}</dt>
                <dd class="mt-2 text-[#52635d]">{{ $organization->municipalities->pluck('name')->join(', ') ?: '—' }}</dd>
            </div>
            @if ($organization->reviewed_at)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.reviewed_by') }}</dt>
                    <dd class="mt-2 text-[#355b4c]">{{ $organization->reviewedBy?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.organizations.reviewed_at') }}</dt>
                    <dd class="mt-2 text-[#355b4c]">{{ $organization->reviewed_at->format('d.m.Y H:i') }}</dd>
                </div>
            @endif
        </dl>
    </section>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.organizations.review_title') }}</h2>
        @if ($statusOptions !== [])
            <form method="POST" action="{{ route('admin.organizations.status.update', $organization) }}" class="mt-5 flex flex-wrap items-end gap-3">
                @csrf
                @method('PATCH')
                <label class="grid min-w-56 gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('admin.organizations.status') }}
                    <select name="status" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.organizations.save_status') }}</button>
            </form>
        @else
            <p class="mt-3 text-sm text-[#718078]">{{ __('admin.organizations.no_transitions') }}</p>
        @endif
    </section>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.organizations.members_title') }}</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="border-b border-[#edf0eb] text-xs uppercase tracking-wide text-[#718078]">
                    <tr>
                        <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.organizations.member_name') }}</th>
                        <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.organizations.member_email') }}</th>
                        <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.organizations.member_role') }}</th>
                        <th class="px-3 py-3 font-semibold" scope="col">{{ __('admin.organizations.member_status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#edf0eb]">
                    @forelse ($organization->memberships as $membership)
                        <tr>
                            <th class="px-3 py-4 font-medium text-[#355b4c]" scope="row">{{ $membership->user?->name ?? '—' }}</th>
                            <td class="px-3 py-4 text-[#52635d]">{{ $membership->user?->email ?? '—' }}</td>
                            <td class="px-3 py-4 text-[#52635d]">{{ $membership->role->label() }}</td>
                            <td class="px-3 py-4 text-[#52635d]">{{ $membership->status->label() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-3 py-8 text-center text-[#718078]" colspan="4">{{ __('admin.organizations.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-semibold text-[#23463b]">{{ __('admin.organizations.activity_title') }}</h2>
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
                <p class="py-4 text-sm text-[#718078]">{{ __('admin.organizations.activity_empty') }}</p>
            @endforelse
        </div>
    </section>
@endsection
