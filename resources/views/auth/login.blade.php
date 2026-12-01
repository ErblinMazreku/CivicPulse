@extends('layouts.auth')

@section('title', __('auth.login.title'))

@section('content')
    <section class="mx-auto max-w-xl rounded-[2rem] border border-[#e1e7df] bg-white p-7 shadow-[0_24px_70px_-45px_rgba(23,60,53,0.35)] sm:p-10">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">CivicPulse</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('auth.login.title') }}</h1>
        <p class="mt-3 leading-7 text-[#66756e]">{{ __('auth.login.intro') }}</p>

        @if (app()->environment('local') && config('app.debug') && filled(config('services.civicpulse_demo_admin.email')) && filled(config('services.civicpulse_demo_admin.password')))
            <section class="mt-6 rounded-2xl border border-[#dce4da] bg-[#edf4eb] p-5" aria-labelledby="demo-admin-heading">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h2 id="demo-admin-heading" class="text-sm font-semibold text-[#23463b]">{{ __('auth.login.demo_title') }}</h2>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-[#426957]">{{ __('auth.login.demo_security_notice') }}</span>
                </div>
                <p class="mt-2 text-sm leading-6 text-[#52635d]">{{ __('auth.login.demo_description') }}</p>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-medium text-[#66756e]">{{ __('auth.login.email') }}</dt>
                        <dd class="mt-1 break-all font-mono text-[#23463b]">{{ config('services.civicpulse_demo_admin.email') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-[#66756e]">{{ __('auth.login.password') }}</dt>
                        <dd class="mt-1 break-all font-mono text-[#23463b]">{{ config('services.civicpulse_demo_admin.password') }}</dd>
                    </div>
                </dl>
                <button
                    class="mt-4 inline-flex min-h-11 items-center justify-center rounded-full border border-[#cbd8cc] bg-white px-5 py-2.5 text-sm font-semibold text-[#35564a] transition hover:bg-[#f3f6f1]"
                    type="button"
                    data-fill-demo-login
                    data-demo-email="{{ config('services.civicpulse_demo_admin.email') }}"
                    data-demo-password="{{ config('services.civicpulse_demo_admin.password') }}"
                >
                    {{ __('auth.login.demo_fill') }}
                </button>
            </section>
        @endif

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
