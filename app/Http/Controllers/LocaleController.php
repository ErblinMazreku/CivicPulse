<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(config('app.supported_locales'))],
        ], [
            'locale.required' => __('ui.validation.locale_invalid'),
            'locale.in' => __('ui.validation.locale_invalid'),
        ]);

        $request->session()->put('locale', $validated['locale']);

        if ($request->user() !== null) {
            $request->user()->forceFill([
                'preferred_locale' => $validated['locale'],
            ])->save();
        }

        return back();
    }
}
