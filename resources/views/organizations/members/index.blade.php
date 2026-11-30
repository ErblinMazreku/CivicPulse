@extends('layouts.auth')

@section('title', __('organizations.members.title'))

@section('content')
    <section class="mx-auto max-w-6xl">
        <a href="{{ route('organizations.dashboard', $organization) }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ $organization->name }}</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('organizations.members.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('organizations.members.intro') }}</p>

        <form method="POST" action="{{ route('organizations.members.store', $organization) }}" class="mt-6 grid gap-4 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm sm:grid-cols-[minmax(0,1fr)_minmax(12rem,0.6fr)_auto] sm:items-end">
            @csrf
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('organizations.members.email') }}
                <input name="email" value="{{ old('email') }}" type="email" maxlength="255" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
            </label>
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('organizations.members.role') }}
                <select name="role" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
                <span class="text-xs font-normal text-[#718078]">{{ __('organizations.members.volunteer_role_help') }}</span>
            </label>
            <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('organizations.members.add') }}</button>
        </form>

        <div class="mt-6 overflow-x-auto rounded-3xl border border-[#e1e7df] bg-white shadow-sm">
            <table class="w-full min-w-[68rem] text-left text-sm">
                <thead class="border-b border-[#edf0eb] bg-[#fbfcfa] text-xs uppercase tracking-wide text-[#718078]">
                    <tr>
                        <th class="px-5 py-4 font-semibold" scope="col">{{ __('organizations.members.name') }}</th>
                        <th class="px-5 py-4 font-semibold" scope="col">{{ __('organizations.members.email_column') }}</th>
                        <th class="px-5 py-4 font-semibold" scope="col" colspan="3">{{ __('organizations.members.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#edf0eb]">
                    @forelse ($memberships as $membership)
                        <tr>
                            <th class="px-5 py-4 font-medium text-[#355b4c]" scope="row">{{ $membership->user->name }}</th>
                            <td class="px-5 py-4 text-[#52635d]">{{ $membership->user->email }}</td>
                            <td class="px-5 py-4" colspan="3">
                                <form method="POST" action="{{ route('organizations.members.update', [$organization, $membership]) }}" class="flex min-w-[38rem] flex-wrap items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="role-{{ $membership->id }}">{{ __('organizations.members.role_column') }}</label>
                                    <select id="role-{{ $membership->id }}" name="role" class="min-w-36 rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->value }}" @selected($membership->role === $role)>{{ $role->label() }}</option>
                                        @endforeach
                                    </select>
                                    <label class="sr-only" for="status-{{ $membership->id }}">{{ __('organizations.members.status_column') }}</label>
                                    <select id="status-{{ $membership->id }}" name="status" class="min-w-36 rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->value }}" @selected($membership->status === $status)>{{ $status->label() }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-xl bg-[#edf4eb] px-4 py-2.5 text-xs font-semibold text-[#355b4c] transition hover:bg-[#dfeadd]">{{ __('organizations.members.save') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-10 text-center text-[#718078]" colspan="5">{{ __('organizations.members.list_empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $memberships->links() }}</div>
    </section>
@endsection
