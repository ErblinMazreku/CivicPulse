@extends('layouts.auth')

@section('title', __('auth.profile.title'))

@section('content')
    <section class="mx-auto max-w-4xl">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ $user->role->label() }}</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">{{ __('auth.profile.title') }}</h1>
        <p class="mt-3 leading-7 text-[#66756e]">{{ __('auth.profile.intro') }}</p>

        <div class="mt-8 grid gap-5">
            <section class="rounded-3xl border border-[#e1e7df] bg-white p-6 sm:p-8" aria-labelledby="profile-details-heading">
                <h2 class="text-xl font-semibold text-[#23463b]" id="profile-details-heading">{{ __('auth.profile.details_title') }}</h2>
                <form class="mt-6 grid gap-5" method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="name">{{ __('auth.profile.name') }}</label>
                        <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="255" required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="email">{{ __('auth.profile.email') }}</label>
                        <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
                    </div>
                    <button class="inline-flex min-h-12 w-fit items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                        {{ __('auth.profile.save_details') }}
                    </button>
                </form>
            </section>

            <section class="rounded-3xl border border-[#e1e7df] bg-white p-6 sm:p-8" aria-labelledby="profile-password-heading">
                <h2 class="text-xl font-semibold text-[#23463b]" id="profile-password-heading">{{ __('auth.profile.password_title') }}</h2>
                <form class="mt-6 grid gap-5" method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="current_password">{{ __('auth.profile.current_password') }}</label>
                        <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="new_password">{{ __('auth.profile.new_password') }}</label>
                        <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="new_password" name="password" type="password" autocomplete="new-password" minlength="12" required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#35564a]" for="password_confirmation">{{ __('auth.profile.password_confirmation') }}</label>
                        <input class="w-full rounded-2xl border border-[#d7e0d7] bg-[#fbfcfa] px-4 py-3.5 text-[#172a27] outline-none transition focus:border-[#4c8069] focus:ring-2 focus:ring-[#4c8069]/20" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
                    </div>
                    <button class="inline-flex min-h-12 w-fit items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                        {{ __('auth.profile.save_password') }}
                    </button>
                </form>
            </section>

            <section class="rounded-3xl border border-[#e1e7df] bg-white p-6 sm:p-8" aria-labelledby="profile-notifications-heading">
                <h2 class="text-xl font-semibold text-[#23463b]" id="profile-notifications-heading">{{ __('auth.profile.notifications_title') }}</h2>
                <form class="mt-6 grid gap-5" method="POST" action="{{ route('profile.notifications.update') }}">
                    @csrf
                    @method('PUT')
                    <input name="email_notifications" type="hidden" value="0">
                    <label class="flex items-start gap-3 text-sm leading-6 text-[#52635d]">
                        <input class="mt-1 size-4 rounded border-[#b8c8bc] text-[#17483d] focus:ring-[#4c8069]" name="email_notifications" type="checkbox" value="1" @checked(old('email_notifications', $user->email_notifications))>
                        <span>{{ __('auth.profile.email_notifications') }}</span>
                    </label>
                    <input name="in_app_notifications" type="hidden" value="0">
                    <label class="flex items-start gap-3 text-sm leading-6 text-[#52635d]">
                        <input class="mt-1 size-4 rounded border-[#b8c8bc] text-[#17483d] focus:ring-[#4c8069]" name="in_app_notifications" type="checkbox" value="1" @checked(old('in_app_notifications', $user->in_app_notifications))>
                        <span>{{ __('auth.profile.in_app_notifications') }}</span>
                    </label>
                    <button class="inline-flex min-h-12 w-fit items-center justify-center rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2" type="submit">
                        {{ __('auth.profile.save_notifications') }}
                    </button>
                </form>
            </section>
        </div>
    </section>
@endsection
