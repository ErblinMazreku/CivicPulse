@extends('admin.layout')

@section('title', __('admin.users.profile_title'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-[#4c8069] hover:text-[#17483d]">← {{ __('admin.users.title') }}</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ $user->name }}</h1>
            <p class="mt-2 text-[#66756e]">{{ $user->email }}</p>
        </div>
        <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $user->is_active ? 'bg-[#e7f0e5] text-[#426957]' : 'bg-[#fff0ed] text-[#93473e]' }}">
            {{ $user->is_active ? __('admin.users.active') : __('admin.users.suspended_status') }}
        </span>
    </div>

    <section class="mt-6 grid gap-5 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:grid-cols-2">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.users.role') }}</p>
            <p class="mt-2 font-semibold text-[#355b4c]">{{ $user->role->label() }}</p>
        </div>
        @if ($user->municipality)
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.users.municipality') }}</p>
                <p class="mt-2 font-semibold text-[#355b4c]">{{ $user->municipality->localizedName() }}</p>
            </div>
        @endif
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.users.created_at') }}</p>
            <p class="mt-2 font-semibold text-[#355b4c]">{{ $user->created_at->format('d.m.Y H:i') }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.users.email') }}</p>
            <p class="mt-2 font-semibold text-[#355b4c]">{{ $user->email_verified_at ? __('admin.users.email_verified') : __('admin.users.email_unverified') }}</p>
        </div>
        @if ($user->suspended_at)
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#718078]">{{ __('admin.users.suspended_at') }}</p>
                <p class="mt-2 font-semibold text-[#355b4c]">{{ $user->suspended_at->format('d.m.Y H:i') }}</p>
            </div>
        @endif
    </section>

    <section class="mt-6 grid gap-5 xl:grid-cols-2">
        <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-[#23463b]">{{ __('admin.users.change_role') }}</h2>
            @can('changeRole', $user)
                <form method="POST" action="{{ route('admin.users.role.update', $user) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')
                    <label class="grid min-w-56 flex-1 gap-2 text-sm font-medium text-[#52635d]">
                        {{ __('admin.users.role') }}
                        <select name="role" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="grid min-w-56 flex-1 gap-2 text-sm font-medium text-[#52635d]">
                        {{ __('admin.users.municipality') }}
                        <select name="municipality_id" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                            <option value="">{{ __('admin.users.select_municipality') }}</option>
                            @foreach ($municipalities as $municipality)
                                <option value="{{ $municipality->id }}" @selected((string) old('municipality_id', $user->municipality_id) === (string) $municipality->id)>{{ $municipality->localizedName() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.users.save_role') }}</button>
                </form>
                <p class="mt-3 text-sm leading-6 text-[#718078]">{{ __('admin.users.municipality_role_help') }}</p>
            @else
                <p class="mt-3 text-sm leading-6 text-[#718078]">{{ __('admin.users.role_locked') }}</p>
            @endcan
        </article>

        <article class="rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-[#23463b]">{{ __('admin.users.account_status') }}</h2>
            @if ($user->is_active)
                @can('suspend', $user)
                    <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="mt-4" onsubmit="return confirm(@js(__('admin.users.confirm_suspend')))">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-xl border border-[#ebc8c2] px-5 py-3 text-sm font-semibold text-[#93473e] transition hover:bg-[#fff3f1]">{{ __('admin.users.suspend') }}</button>
                    </form>
                @endcan
            @else
                @can('reactivate', $user)
                    <form method="POST" action="{{ route('admin.users.reactivate', $user) }}" class="mt-4">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.users.reactivate') }}</button>
                    </form>
                @endcan
            @endif
        </article>
    </section>

    <section class="mt-6 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#23463b]">{{ __('admin.users.activity_title') }}</h2>
        <div class="mt-4 divide-y divide-[#edf0eb]">
            @forelse ($activityLogs as $activityLog)
                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="font-medium text-[#355b4c]">{{ __('admin.audit.actions.'.$activityLog->action) }}</p>
                        <p class="mt-1 text-sm text-[#718078]">{{ __('admin.audit.actor') }}: {{ $activityLog->actor?->name ?? '—' }}</p>
                    </div>
                    <time class="text-sm text-[#718078]" datetime="{{ $activityLog->created_at->toIso8601String() }}">{{ $activityLog->created_at->format('d.m.Y H:i') }}</time>
                </div>
            @empty
                <p class="py-5 text-sm text-[#718078]">{{ __('admin.users.no_activity') }}</p>
            @endforelse
        </div>
    </section>
@endsection
