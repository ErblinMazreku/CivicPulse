<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\AuditLog;
use App\Models\Municipality;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::enum(UserRole::class)],
            'status' => ['nullable', Rule::in(['active', 'suspended'])],
        ]);

        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'is_active', 'created_at'])
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['role'] ?? null, fn (Builder $query, string $role): Builder => $query->where('role', $role))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where('is_active', $status === 'active'))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'filters' => $filters,
        ]);
    }

    public function show(User $user): View
    {
        Gate::authorize('view', $user);

        $activityLogs = $user->activityLogs()
            ->with('actor:id,name')
            ->latest('created_at')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.users.show', [
            'user' => $user,
            'roles' => UserRole::cases(),
            'activityLogs' => $activityLogs,
            'municipalities' => Municipality::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $newRole = UserRole::from($validated['role']);
        $previousRole = $user->role;
        $previousMunicipalityId = $user->municipality_id === null ? null : (int) $user->municipality_id;
        $newMunicipalityId = $newRole === UserRole::MunicipalityAdmin
            ? (int) $validated['municipality_id']
            : null;

        if ($previousRole === $newRole && $previousMunicipalityId === $newMunicipalityId) {
            return back()->with('status', __('admin.users.role_unchanged'));
        }

        $changes = [
            'before' => [],
            'after' => [],
        ];

        if ($previousRole !== $newRole) {
            $changes['before']['role'] = $previousRole->value;
            $changes['after']['role'] = $newRole->value;
        }

        if ($previousMunicipalityId !== $newMunicipalityId) {
            $changes['before']['municipality_id'] = $previousMunicipalityId;
            $changes['after']['municipality_id'] = $newMunicipalityId;
        }

        $action = $previousRole === $newRole ? 'user.municipality_changed' : 'user.role_changed';

        DB::transaction(function () use ($request, $user, $newRole, $newMunicipalityId, $changes, $action): void {
            $user->forceFill([
                'role' => $newRole,
                'municipality_id' => $newMunicipalityId,
            ])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => $action,
                'target_type' => User::class,
                'target_id' => $user->getKey(),
                'changes' => $changes,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        $message = $previousRole === $newRole
            ? __('admin.users.municipality_updated')
            : __('admin.users.role_updated');

        return to_route('admin.users.show', $user)->with('status', $message);
    }
}
