<div>
    <!-- When there is no desire, all things are at peace. - Laozi -->
</div>
@extends('admin.layout')

@section('title', __('volunteer.admin.title'))

@section('content')
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('volunteer.admin.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('volunteer.admin.intro') }}</p>
    </div>

    <form method="GET" action="{{ route('admin.volunteers.index') }}" class="mt-6 grid gap-4 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm sm:grid-cols-2 xl:grid-cols-3">
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('volunteer.admin.search') }}
            <input name="search" value="{{ $filters['search'] ?? '' }}" type="search" maxlength="100" placeholder="{{ __('volunteer.admin.search_placeholder') }}" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
        </label>
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('volunteer.admin.status') }}
            <select name="status" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                <option value="">{{ __('volunteer.admin.all_statuses') }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex flex-wrap items-end gap-3">
            <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('volunteer.admin.filter') }}</button>
            <a href="{{ route('admin.volunteers.index') }}" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#52635d] transition hover:bg-[#f3f6f1]">{{ __('volunteer.admin.clear') }}</a>
        </div>
    </form>

    <div class="mt-6 overflow-x-auto rounded-3xl border border-[#e1e7df] bg-white shadow-sm">
        <table class="w-full min-w-[68rem] text-left text-sm">
            <thead class="border-b border-[#edf0eb] bg-[#fbfcfa] text-xs uppercase tracking-wide text-[#718078]">
                <tr>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('volunteer.admin.name') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('volunteer.admin.email') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('volunteer.admin.service_areas') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('volunteer.admin.skills') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('volunteer.admin.status') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('volunteer.admin.created_at') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('volunteer.admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#edf0eb]">
                @forelse ($profiles as $profile)
                    <tr>
                        <th class="px-5 py-4 font-semibold text-[#23463b]" scope="row">{{ $profile->user->name }}</th>
                        <td class="px-5 py-4 text-[#52635d]">{{ $profile->user->email }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ number_format($profile->service_areas_count) }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ number_format($profile->skills_count + count($profile->custom_skills ?? [])) }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ $profile->status->label() }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-[#718078]">{{ $profile->created_at->format('d.m.Y') }}</td>
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.volunteers.show', $profile) }}" class="font-semibold text-[#3d755e] hover:text-[#17483d]">{{ __('volunteer.admin.view') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-[#718078]" colspan="7">{{ __('volunteer.admin.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $profiles->links() }}</div>
@endsection
