<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $user = $request->user();
        $roles = array_map(
            static fn (string $role): ?UserRole => UserRole::tryFrom($role),
            $allowedRoles,
        );
        $roles = array_filter($roles);

        abort_unless(
            $user instanceof User && $user->hasRole(...$roles),
            Response::HTTP_FORBIDDEN,
        );

        return $next($request);
    }
}
