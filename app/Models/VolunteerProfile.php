<?php

namespace App\Models;

use App\Enums\VolunteerProfileStatus;
use Database\Factories\VolunteerProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['user_id', 'bio', 'contact_phone', 'custom_skills', 'service_categories', 'status', 'reviewed_by', 'reviewed_at'])]
class VolunteerProfile extends Model
{
    /** @use HasFactory<VolunteerProfileFactory> */
    use HasFactory;

    protected $attributes = [
        'custom_skills' => '[]',
        'service_categories' => '[]',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(VolunteerSkill::class, 'volunteer_profile_skill')
            ->withTimestamps();
    }

    public function municipalities(): BelongsToMany
    {
        return $this->belongsToMany(Municipality::class)->withTimestamps();
    }

    public function availabilitySlots(): HasMany
    {
        return $this->hasMany(VolunteerProfileAvailability::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(VolunteerTaskAssignment::class);
    }

    public function activityLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'target');
    }

    protected function casts(): array
    {
        return [
            'custom_skills' => 'array',
            'service_categories' => 'array',
            'status' => VolunteerProfileStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }
}
