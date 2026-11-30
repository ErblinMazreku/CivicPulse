<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Notifications\EmailVerificationNotification;
use App\Notifications\PasswordResetNotification;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'role' => UserRole::Citizen->value,
        'is_active' => true,
        'email_notifications' => true,
        'in_app_notifications' => true,
    ];

    public function activityLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'target');
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function organizationMemberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class);
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_memberships')
            ->withPivot(['role', 'status', 'added_by', 'reviewed_by', 'joined_at'])
            ->withTimestamps();
    }

    public function volunteerProfile(): HasOne
    {
        return $this->hasOne(VolunteerProfile::class);
    }

    public function createdCampaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'created_by');
    }

    public function volunteerTaskAssignments(): HasMany
    {
        return $this->hasMany(VolunteerTaskAssignment::class, 'assigned_by');
    }

    public function hasRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function sendEmailVerificationNotification(): void
    {
        if (config('mail.default') === 'log') {
            throw new TransportException('Email verification codes cannot be sent using the log mailer.');
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $codeHash = Hash::make($code);
        $now = now();

        DB::table('email_verification_codes')->updateOrInsert(
            ['user_id' => $this->getKey()],
            [
                'code_hash' => $codeHash,
                'expires_at' => $now->copy()->addMinutes(config('auth.verification.code_expire')),
                'attempts' => 0,
                'last_sent_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        try {
            $this->notify(new EmailVerificationNotification($code));
        } catch (TransportExceptionInterface $exception) {
            DB::table('email_verification_codes')
                ->where('user_id', $this->getKey())
                ->where('code_hash', $codeHash)
                ->delete();

            throw $exception;
        }
    }

    public function canResendEmailVerificationNotification(): bool
    {
        $lastSentAt = DB::table('email_verification_codes')
            ->where('user_id', $this->getKey())
            ->value('last_sent_at');

        return $lastSentAt === null
            || Carbon::parse($lastSentAt)
                ->addSeconds(config('auth.verification.code_resend_cooldown'))
                ->lessThanOrEqualTo(now());
    }

    public function verifyEmailVerificationCode(string $code): bool
    {
        return DB::transaction(function () use ($code): bool {
            $challenge = DB::table('email_verification_codes')
                ->where('user_id', $this->getKey())
                ->lockForUpdate()
                ->first();

            if ($challenge === null) {
                return false;
            }

            if (Carbon::parse($challenge->expires_at)->isPast()) {
                DB::table('email_verification_codes')
                    ->where('user_id', $this->getKey())
                    ->delete();

                return false;
            }

            if ((int) $challenge->attempts >= config('auth.verification.code_max_attempts')) {
                return false;
            }

            if (! Hash::check($code, $challenge->code_hash)) {
                DB::table('email_verification_codes')
                    ->where('user_id', $this->getKey())
                    ->increment('attempts');

                return false;
            }

            if (! $this->hasVerifiedEmail()) {
                $this->markEmailAsVerified();
            }

            DB::table('email_verification_codes')
                ->where('user_id', $this->getKey())
                ->delete();

            return true;
        });
    }

    /**
     * @param  string  $token
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new PasswordResetNotification($token));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'suspended_at' => 'datetime',
            'email_notifications' => 'boolean',
            'in_app_notifications' => 'boolean',
        ];
    }
}
