<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Report;
use App\Models\User;
use App\Models\VolunteerTaskAssignment;
use App\Policies\AuditLogPolicy;
use App\Policies\ReportPolicy;
use App\Policies\UserPolicy;
use App\Policies\VolunteerTaskAssignmentPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(AuditLog::class, AuditLogPolicy::class);
        Gate::policy(VolunteerTaskAssignment::class, VolunteerTaskAssignmentPolicy::class);

        Gate::define(
            'access-administration',
            static fn (User $user): bool => $user->hasRole(UserRole::SuperAdmin),
        );

        RateLimiter::for('login', static function (Request $request): Limit {
            $submittedEmail = $request->input('email');
            $email = is_string($submittedEmail) ? Str::lower($submittedEmail) : '';

            return Limit::perMinute(5)->by(
                Str::transliterate($email.'|'.$request->ip()),
            );
        });
    }
}
