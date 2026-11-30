<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class UserProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        Gate::authorize('view', $user);

        return view('profile.edit', ['user' => $user]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
        ], [
            'name.required' => __('auth.validation.name_required'),
            'email.required' => __('auth.validation.email_required'),
            'email.email' => __('auth.validation.email_invalid'),
            'email.unique' => __('auth.validation.email_taken'),
        ]);

        $emailChanged = $user->email !== $validated['email'];
        $user->fill($validated);

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (TransportExceptionInterface $exception) {
                report($exception);

                return to_route('profile.edit')
                    ->with('status', __('auth.profile.email_changed'))
                    ->withErrors(['email' => __('auth.verification.delivery_failed')]);
            }
        }

        return to_route('profile.edit')->with(
            'status',
            $emailChanged ? __('auth.profile.email_changed') : __('auth.profile.updated'),
        );
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', Password::min(12), 'confirmed'],
        ], [
            'current_password.required' => __('auth.validation.current_password_required'),
            'current_password.current_password' => __('auth.validation.current_password_invalid'),
            'password.required' => __('auth.validation.password_required'),
            'password.min' => __('auth.validation.password_minimum'),
            'password.confirmed' => __('auth.validation.password_confirmation'),
        ]);

        $user->forceFill(['password' => $validated['password']])->save();

        return to_route('profile.edit')->with('status', __('auth.profile.password_updated'));
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $user = $request->user();
        Gate::authorize('update', $user);

        $request->validate([
            'email_notifications' => ['required', 'boolean'],
            'in_app_notifications' => ['required', 'boolean'],
        ]);

        $user->forceFill([
            'email_notifications' => $request->boolean('email_notifications'),
            'in_app_notifications' => $request->boolean('in_app_notifications'),
        ])->save();

        return to_route('profile.edit')->with('status', __('auth.profile.notifications_updated'));
    }
}
