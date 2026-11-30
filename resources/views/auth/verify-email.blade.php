@extends('layouts.auth')

@section('title', __('auth.verification.title'))

@section('content')
    <section class="mx-auto max-w-2xl rounded-[2rem] border border-[#e1e7df] bg-white p-7 shadow-[0_24px_70px_-45px_rgba(23,60,53,0.35)] sm:p-10">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">CivicPulse</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('auth.verification.title') }}</h1>
        <p class="mt-3 leading-7 text-[#66756e]">{{ __('auth.verification.intro') }}</p>

        <form class="mt-7 grid gap-5" method="POST" action="{{ route('verification.code.verify') }}">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="code">{{ __('auth.verification.code_label') }}</label>
                <input class="w-full max-w-sm rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-lg tracking-[0.3em] text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus>
            </div>
            <button class="inline-flex min-h-12 w-fit items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                {{ __('auth.verification.verify') }}
            </button>
        </form>

        <form class="mt-4" method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#d7e0d7] px-6 py-3.5 text-sm font-semibold text-[#35564a] transition hover:bg-[#f6f7f2] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                {{ __('auth.verification.resend') }}
            </button>
        </form>
    </section>
@endsection
