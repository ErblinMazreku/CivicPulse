@extends('layouts.auth')

@section('title', __('auth.login.title'))

@section('content')
    <section class="mx-auto max-w-xl rounded-[2rem] border border-[#e1e7df] bg-white p-7 shadow-[0_24px_70px_-45px_rgba(23,60,53,0.35)] sm:p-10">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">CivicPulse</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('auth.login.title') }}</h1>
        <p class="mt-3 leading-7 text-[#66756e]">{{ __('auth.login.intro') }}</p>

        <form class="mt-8 grid gap-5" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="email">{{ __('auth.login.email') }}</label>
                <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="password">{{ __('auth.login.password') }}</label>
                <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                <label class="inline-flex items-center gap-2 text-[#52635d]" for="remember">
                    <input class="size-4 rounded border-[#b8c8bc] text-[#17483d] focus:ring-[#4c8069]" id="remember" name="remember" type="checkbox" value="1">
                    {{ __('auth.login.remember') }}
                </label>
                <a class="font-semibold text-[#426957] underline-offset-4 hover:underline" href="{{ route('password.request') }}">{{ __('auth.login.forgot') }}</a>
            </div>
            <button class="mt-1 inline-flex min-h-12 items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                {{ __('auth.login.submit') }}
            </button>
        </form>

        <p class="mt-7 text-center text-sm text-[#66756e]">
            {{ __('auth.login.no_account') }}
            <a class="font-semibold text-[#426957] underline-offset-4 hover:underline" href="{{ route('register') }}">{{ __('auth.login.register_link') }}</a>
        </p>
    </section>
@endsection
