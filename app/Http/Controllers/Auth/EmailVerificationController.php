<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EmailVerificationController extends Controller
{
    public function notice(): View
    {
        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        DB::table('email_verification_codes')
            ->where('user_id', $request->user()->getKey())
            ->delete();

        return to_route('dashboard')->with('status', __('auth.email_verified'));
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => __('auth.validation.verification_code_required'),
            'code.digits' => __('auth.validation.verification_code_invalid'),
        ]);

        if (! $request->user()->verifyEmailVerificationCode((string) $validated['code'])) {
            return back()->withErrors([
                'code' => __('auth.verification.code_invalid'),
            ]);
        }

        return to_route('dashboard')->with('status', __('auth.email_verified'));
    }

    public function resend(Request $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            if (! $request->user()->canResendEmailVerificationNotification()) {
                return back()->withErrors([
                    'email' => __('auth.verification.resend_throttled'),
                ]);
            }

            try {
                $request->user()->sendEmailVerificationNotification();
            } catch (TransportExceptionInterface $exception) {
                report($exception);

                return back()->withErrors([
                    'email' => __('auth.verification.delivery_failed'),
                ]);
            }
        }

        return back()->with('status', __('auth.verification.code_sent'));
    }
}
