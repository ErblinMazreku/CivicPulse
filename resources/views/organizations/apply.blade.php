@extends('layouts.auth')

@section('title', __('organizations.application.title'))

@section('content')
    <section class="mx-auto max-w-3xl">
        <a href="{{ route('organizations.index') }}" class="text-sm font-semibold text-[#3d755e] hover:text-[#17483d]">&larr; {{ __('organizations.index.title') }}</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('organizations.application.title') }}</h1>
        <p class="mt-2 leading-7 text-[#66756e]">{{ __('organizations.application.intro') }}</p>

        <form method="POST" action="{{ route('organizations.store') }}" class="mt-6 grid gap-5 rounded-3xl border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-8">
            @csrf
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('organizations.application.name') }}
                <input name="name" value="{{ old('name') }}" type="text" maxlength="180" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
            </label>
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('organizations.application.description') }}
                <textarea name="description" rows="5" maxlength="3000" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">{{ old('description') }}</textarea>
            </label>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('organizations.application.contact_email') }}
                    <input name="contact_email" value="{{ old('contact_email') }}" type="email" maxlength="255" required class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                </label>
                <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                    {{ __('organizations.application.contact_phone') }}
                    <input name="contact_phone" value="{{ old('contact_phone') }}" type="tel" maxlength="32" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
                </label>
            </div>
            <label class="grid gap-2 text-sm font-medium text-[#52635d]">
                {{ __('organizations.application.website') }}
                <input name="website" value="{{ old('website') }}" type="url" maxlength="255" class="rounded-xl border-[#dce4da] text-sm focus:border-[#4c8069] focus:ring-[#4c8069]">
            </label>

            <fieldset class="grid gap-3">
                <legend class="text-sm font-medium text-[#52635d]">{{ __('organizations.application.service_areas') }}</legend>
                @if ($municipalities->isEmpty())
                    <p class="rounded-xl bg-[#f3f6f1] px-4 py-3 text-sm leading-6 text-[#66756e]">{{ __('organizations.application.no_municipalities') }}</p>
                @else
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach ($municipalities as $municipality)
                            <label class="flex items-center gap-3 rounded-xl border border-[#e1e7df] px-4 py-3 text-sm text-[#52635d]">
                                <input type="checkbox" name="municipality_ids[]" value="{{ $municipality->id }}" @checked(in_array((string) $municipality->id, array_map('strval', old('municipality_ids', [])), true)) class="rounded border-[#cfd9cf] text-[#3d755e] focus:ring-[#4c8069]">
                                <span>{{ $municipality->localizedName() }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </fieldset>

            <button type="submit" @disabled($municipalities->isEmpty()) class="w-fit rounded-full bg-[#17483d] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#10392f] disabled:cursor-not-allowed disabled:opacity-50">{{ __('organizations.application.submit') }}</button>
        </form>
    </section>
@endsection
