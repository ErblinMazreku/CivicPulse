@extends('layouts.auth')

@section('title', __('auth.register.title'))

@section('content')
    <section class="mx-auto max-w-xl rounded-[2rem] border border-[#e1e7df] bg-white p-7 shadow-[0_24px_70px_-45px_rgba(23,60,53,0.35)] sm:p-10">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">CivicPulse</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('auth.register.title') }}</h1>
        <p class="mt-3 leading-7 text-[#66756e]">{{ __('auth.register.intro') }}</p>
        <p class="mt-5 rounded-2xl bg-[#edf4eb] px-4 py-3 text-sm leading-6 text-[#426957]">{{ __('auth.register.role_notice') }}</p>

        <form class="mt-7 grid gap-5" method="POST" action="{{ route('register.store') }}">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="name">{{ __('auth.register.name') }}</label>
                <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="email">{{ __('auth.register.email') }}</label>
                <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" maxlength="255" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="municipality_id">{{ __('auth.register.municipality') }}</label>
                <select class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="municipality_id" name="municipality_id">
                    <option value="">{{ __('auth.register.municipality_optional') }}</option>
                    @foreach ($municipalities as $municipality)
                        <option value="{{ $municipality->id }}" @selected((string) old('municipality_id') === (string) $municipality->id)>{{ $municipality->localizedName() }}</option>
                    @endforeach
                </select>
                @error('municipality_id')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="password">{{ __('auth.register.password') }}</label>
                <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="password" name="password" type="password" autocomplete="new-password" minlength="12" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="password_confirmation">{{ __('auth.register.password_confirmation') }}</label>
                <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
            </div>
            <button class="mt-1 inline-flex min-h-12 items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                {{ __('auth.register.submit') }}
            </button>
        </form>

        <p class="mt-7 text-center text-sm text-[#66756e]">
            {{ __('auth.register.have_account') }}
            <a class="font-semibold text-[#426957] underline-offset-4 hover:underline" href="{{ route('login') }}">{{ __('auth.register.login_link') }}</a>
        </p>
    </section>
@endsection
