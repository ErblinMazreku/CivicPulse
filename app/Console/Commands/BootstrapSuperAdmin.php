<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

#[Signature('civicpulse:bootstrap-super-admin')]
#[Description('Create the initial Super Admin account from local environment credentials')]
class BootstrapSuperAdmin extends Command
{
    public function handle(): int
    {
        $email = config('services.civicpulse_super_admin.email');
        $password = config('services.civicpulse_super_admin.password');

        if (
            ! is_string($email)
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || ! is_string($password)
            || Str::length($password) < 12
        ) {
            $this->error(__('auth.cli.super_admin_bootstrap_configuration_missing'));

            return self::FAILURE;
        }

        [$user, $created] = DB::transaction(function () use ($email, $password): array {
            $user = User::query()->firstOrCreate(
                ['email' => $email],
                [
                    'name' => __('auth.cli.super_admin_default_name'),
                    'password' => $password,
                ],
            );
            $created = $user->wasRecentlyCreated;

            if ($created) {
                $user->forceFill(['role' => UserRole::SuperAdmin])->save();
            }

            return [$user, $created];
        });

        if (! $created && ! $user->hasRole(UserRole::SuperAdmin)) {
            $this->error(__('auth.cli.super_admin_bootstrap_existing_account'));

            return self::FAILURE;
        }

        if (! $user->hasVerifiedEmail() && $user->canResendEmailVerificationNotification()) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (TransportExceptionInterface $exception) {
                report($exception);
                $this->error(__('auth.cli.super_admin_bootstrap_delivery_failed'));

                return self::FAILURE;
            }
        }

        $message = $created
            ? __('auth.cli.super_admin_bootstrap_created', ['email' => $email])
            : __('auth.cli.super_admin_bootstrap_exists', ['email' => $email]);

        $this->info($message);

        return self::SUCCESS;
    }
}
