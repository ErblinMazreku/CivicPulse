<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class UserAccountStatusController extends Controller
{
    public function suspend(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('suspend', $user);

        if (! $user->is_active) {
            return back()->with('status', __('admin.users.already_suspended'));
        }

        DB::transaction(function () use ($request, $user): void {
            $user->forceFill([
                'is_active' => false,
                'suspended_at' => now(),
                'suspended_by' => $request->user()->getAuthIdentifier(),
            ])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'user.suspended',
                'target_type' => User::class,
                'target_id' => $user->getKey(),
                'changes' => [
                    'before' => ['is_active' => true],
                    'after' => ['is_active' => false],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return to_route('admin.users.show', $user)
            ->with('status', __('admin.users.suspended'));
    }

    public function reactivate(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('reactivate', $user);

        if ($user->is_active) {
            return back()->with('status', __('admin.users.already_active'));
        }

        DB::transaction(function () use ($request, $user): void {
            $user->forceFill([
                'is_active' => true,
                'suspended_at' => null,
                'suspended_by' => null,
            ])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'user.reactivated',
                'target_type' => User::class,
                'target_id' => $user->getKey(),
                'changes' => [
                    'before' => ['is_active' => false],
                    'after' => ['is_active' => true],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return to_route('admin.users.show', $user)
            ->with('status', __('admin.users.reactivated'));
    }
}
