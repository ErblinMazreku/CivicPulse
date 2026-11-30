@extends('layouts.auth')

@section('title', __('auth.forgot.title'))

@section('content')
    <section class="mx-auto max-w-xl rounded-[2rem] border border-[#e1e7df] bg-white p-7 shadow-[0_24px_70px_-45px_rgba(23,60,53,0.35)] sm:p-10">
        <h1 class="text-3xl font-semibold tracking-tight text-[#173c35]">{{ __('auth.forgot.title') }}</h1>
        <p class="mt-3 leading-7 text-[#66756e]">{{ __('auth.forgot.intro') }}</p>

        <form class="mt-8 grid gap-5" method="POST" action="{{ route('password.email') }}">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="email">{{ __('auth.forgot.email') }}</label>
                <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            <button class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                {{ __('auth.forgot.submit') }}
            </button>
        </form>

        <a class="mt-6 inline-flex text-sm font-semibold text-[#426957] underline-offset-4 hover:underline" href="{{ route('login') }}">{{ __('auth.forgot.back') }}</a>
    </section>
@endsection
