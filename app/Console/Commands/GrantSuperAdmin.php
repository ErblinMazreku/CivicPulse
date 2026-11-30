<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('civicpulse:grant-super-admin {email} {--force}')]
#[Description('Grant the super administrator role to a verified account')]
class GrantSuperAdmin extends Command
{
    public function handle(): int
    {
        if (app()->isProduction() && ! $this->option('force')) {
            $this->error(__('auth.cli.super_admin_requires_force'));

            return self::FAILURE;
        }

        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user instanceof User) {
            $this->error(__('auth.cli.user_not_found'));

            return self::FAILURE;
        }

        if (! $user->hasVerifiedEmail()) {
            $this->error(__('auth.cli.email_must_be_verified'));

            return self::FAILURE;
        }

        $user->forceFill(['role' => UserRole::SuperAdmin])->save();

        $this->info(__('auth.cli.super_admin_granted', ['email' => $user->email]));

        return self::SUCCESS;
    }
}
