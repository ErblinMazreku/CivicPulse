<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BootstrapSuperAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_bootstrap_requires_a_dedicated_admin_password_not_the_smtp_password(): void
    {
        Config::set([
            'services.civicpulse_super_admin.email' => 'superadmin@civicpulse.com',
            'services.civicpulse_super_admin.password' => null,
            'mail.mailers.smtp.password' => 'smtp-credential-only',
        ]);

        $this->artisan('civicpulse:bootstrap-super-admin')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'superadmin@civicpulse.com']);
    }

    public function test_bootstrap_creates_an_unverified_super_admin_with_a_hashed_password(): void
    {
        Notification::fake();
        Config::set([
            'services.civicpulse_super_admin.email' => 'superadmin@civicpulse.com',
            'services.civicpulse_super_admin.password' => 'CivicPulse!Admin2026',
        ]);

        $this->artisan('civicpulse:bootstrap-super-admin')
            ->assertExitCode(0);

        $user = User::query()->where('email', 'superadmin@civicpulse.com')->sole();

        $this->assertSame(UserRole::SuperAdmin, $user->role);
        $this->assertNull($user->email_verified_at);
        $this->assertTrue(Hash::check('CivicPulse!Admin2026', $user->password));
        $this->assertDatabaseHas('email_verification_codes', ['user_id' => $user->getKey()]);
        Notification::assertSentTo($user, EmailVerificationNotification::class);
    }

    public function test_bootstrap_is_idempotent_and_does_not_replace_an_existing_super_admin_password(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'superadmin@civicpulse.com',
            'password' => 'ExistingAdmin!Password2026',
        ]);
        $user->forceFill(['role' => UserRole::SuperAdmin])->save();
        $existingPasswordHash = $user->password;
        Config::set([
            'services.civicpulse_super_admin.email' => 'superadmin@civicpulse.com',
            'services.civicpulse_super_admin.password' => 'ReplacementAdmin!Password2027',
        ]);

        $this->artisan('civicpulse:bootstrap-super-admin')
            ->assertExitCode(0);

        $this->assertSame($existingPasswordHash, $user->fresh()->password);
    }

    public function test_bootstrap_does_not_promote_an_existing_citizen_account(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create([
            'email' => 'superadmin@civicpulse.com',
        ]);
        Config::set([
            'services.civicpulse_super_admin.email' => 'superadmin@civicpulse.com',
            'services.civicpulse_super_admin.password' => 'CivicPulse!Admin2026',
        ]);

        $this->artisan('civicpulse:bootstrap-super-admin')
            ->assertExitCode(1);

        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
        $this->assertNull($user->fresh()->email_verified_at);
    }
}
