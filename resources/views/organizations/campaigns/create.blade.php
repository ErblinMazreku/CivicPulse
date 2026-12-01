@extends('layouts.auth')

@section('title', __('volunteer.campaigns.new_title'))

@section('content')
    <section class="mx-auto max-w-3xl">
        <a href="{{ route('organizations.campaigns.index', $organization) }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ __('volunteer.campaigns.back') }}</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('volunteer.campaigns.new_title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('volunteer.campaigns.intro') }}</p>

        @if ($municipalities->isEmpty())
            <p class="mt-6 rounded-2xl border border-[#e8d9b8] bg-[#fff9e9] px-5 py-4 text-sm leading-6 text-[#755b2b]" role="status">{{ __('volunteer.campaigns.no_service_areas') }}</p>
        @endif

        <form method="POST" action="{{ route('organizations.campaigns.store', $organization) }}" class="mt-6 grid gap-5 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
            @csrf
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('volunteer.campaigns.name') }}
                <input name="title" value="{{ old('title') }}" type="text" maxlength="180" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
            </label>
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('volunteer.campaigns.description') }}
                <textarea name="description" rows="5" maxlength="5000" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">{{ old('description') }}</textarea>
            </label>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('volunteer.campaigns.category') }}
                    <select name="category" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                        <option value="">{{ __('volunteer.campaigns.select_category') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected(old('category') === $category->value)>{{ $category->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('volunteer.campaigns.municipality') }}
                    <select name="municipality_id" required @disabled($municipalities->isEmpty()) class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069] disabled:bg-[#f3f5f1]">
                        <option value="">{{ __('volunteer.campaigns.select_municipality') }}</option>
                        @foreach ($municipalities as $municipality)
                            <option value="{{ $municipality->id }}" @selected((string) old('municipality_id') === (string) $municipality->id)>{{ $municipality->localizedName() }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('volunteer.campaigns.report') }}
                <select name="report_id" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                    <option value="">{{ __('volunteer.campaigns.no_report') }}</option>
                    @foreach ($reports as $report)
                        <option value="{{ $report->id }}" @selected((string) old('report_id') === (string) $report->id)>{{ $report->title }} — {{ $report->municipality?->localizedName() ?? '—' }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" @disabled($municipalities->isEmpty()) class="w-fit rounded-full bg-[#17483d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f] disabled:cursor-not-allowed disabled:opacity-50">{{ __('volunteer.campaigns.create_submit') }}</button>
        </form>
    </section>
@endsection
