@extends('admin.layout')

@section('title', __('admin.users.title'))

@section('content')
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('admin.users.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('admin.users.intro') }}</p>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-6 grid gap-4 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm sm:grid-cols-2 xl:grid-cols-4">
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.users.search') }}
            <input name="search" value="{{ $filters['search'] ?? '' }}" type="search" maxlength="100" placeholder="{{ __('admin.users.search_placeholder') }}" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.users.role') }}
            <select name="role" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('admin.users.all_roles') }}</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(($filters['role'] ?? '') === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.users.status') }}
            <select name="status" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('admin.users.all_statuses') }}</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>{{ __('admin.users.active') }}</option>
                <option value="suspended" @selected(($filters['status'] ?? '') === 'suspended')>{{ __('admin.users.suspended_status') }}</option>
            </select>
        </label>
        <div class="flex flex-wrap items-end gap-3">
            <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.users.filter') }}</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#52635d] transition hover:bg-[#f3f6f1]">{{ __('admin.users.clear') }}</a>
        </div>
    </form>

    <div class="mt-6 overflow-x-auto rounded-3xl border border-[#e1e7df] bg-white shadow-sm">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead class="border-b border-[#edf0eb] bg-[#fbfcfa] text-xs uppercase tracking-wide text-[#718078]">
                <tr>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.users.name') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.users.email') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.users.role') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.users.account_status') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.users.created_at') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.users.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#edf0eb]">
                @forelse ($users as $user)
                    <tr>
                        <th class="px-5 py-4 font-semibold text-[#23463b]" scope="row">{{ $user->name }}</th>
                        <td class="px-5 py-4 text-[#52635d]">{{ $user->email }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ $user->role->label() }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $user->is_active ? 'bg-[#e7f0e5] text-[#426957]' : 'bg-[#fff0ed] text-[#93473e]' }}">
                                {{ $user->is_active ? __('admin.users.active') : __('admin.users.suspended_status') }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-[#718078]">{{ $user->created_at->format('d.m.Y') }}</td>
                        <td class="px-5 py-4">
                            <a class="font-semibold text-[#3d755e] hover:text-[#17483d]" href="{{ route('admin.users.show', $user) }}">{{ __('admin.users.view') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-[#718078]" colspan="6">{{ __('admin.users.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
@endsection
