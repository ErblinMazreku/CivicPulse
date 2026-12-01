@extends('admin.layout')

@section('title', __('admin.municipalities.title'))

@section('content')
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('admin.municipalities.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('admin.municipalities.intro') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.municipalities.store') }}" class="mt-6 grid gap-4 rounded-3xl border border-[#e1e7df] bg-white p-5 shadow-sm sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
        @csrf
        <label class="grid gap-2 text-sm font-medium text-[#52635d]">
            {{ __('admin.municipalities.name') }}
            <input name="name" value="{{ old('name') }}" type="text" maxlength="120" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
        </label>
        <button type="submit" class="rounded-xl bg-[#17483d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f]">{{ __('admin.municipalities.create') }}</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-3xl border border-[#e1e7df] bg-white shadow-sm">
        <table class="w-full min-w-[42rem] text-left text-sm">
            <thead class="border-b border-[#edf0eb] bg-[#fbfcfa] text-xs uppercase tracking-wide text-[#718078]">
                <tr>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.municipalities.name') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.municipalities.users') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.municipalities.reports') }}</th>
                    <th class="px-5 py-4 font-semibold" scope="col">{{ __('admin.municipalities.created_at') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#edf0eb]">
                @forelse ($municipalities as $municipality)
                    <tr>
                        <th class="px-5 py-4 font-semibold text-[#23463b]" scope="row">{{ $municipality->localizedName() }}</th>
                        <td class="px-5 py-4 text-[#52635d]">{{ number_format($municipality->users_count) }}</td>
                        <td class="px-5 py-4 text-[#52635d]">{{ number_format($municipality->reports_count) }}</td>
                        <td class="px-5 py-4 text-[#718078]">{{ $municipality->created_at->format('d.m.Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-10 text-center text-[#718078]" colspan="4">{{ __('admin.municipalities.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $municipalities->links() }}</div>
@endsection
