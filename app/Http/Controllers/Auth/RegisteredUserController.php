<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Municipality;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'municipalities' => Municipality::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'municipality_id' => ['nullable', 'integer', 'exists:municipalities,id'],
            'password' => ['required', 'string', Password::min(12), 'confirmed'],
        ], [
            'name.required' => __('auth.validation.name_required'),
            'email.required' => __('auth.validation.email_required'),
            'email.email' => __('auth.validation.email_invalid'),
            'email.unique' => __('auth.validation.email_taken'),
            'municipality_id.exists' => __('auth.validation.municipality_invalid'),
            'password.required' => __('auth.validation.password_required'),
            'password.min' => __('auth.validation.password_minimum'),
            'password.confirmed' => __('auth.validation.password_confirmation'),
        ]);

        $user = User::query()->make([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->municipality_id = $validated['municipality_id'] ?? null;
        $user->preferred_locale = app()->getLocale();
        $user->save();

        Auth::login($user);

        try {
            event(new Registered($user));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return to_route('verification.notice')
                ->withErrors(['email' => __('auth.verification.delivery_failed')]);
        }

        return to_route('verification.notice');
    }
}
