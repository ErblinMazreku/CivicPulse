<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole(UserRole::MunicipalityAdmin)) {
            return to_route('municipality.dashboard');
        }

        if ($user->hasRole(UserRole::SuperAdmin)) {
            return to_route('admin.dashboard');
        }

        return view('dashboard', [
            'user' => $user,
            'roleLabel' => $user->role->label(),
            'roleDescription' => $user->role->dashboardDescription(),
        ]);
    }
}
