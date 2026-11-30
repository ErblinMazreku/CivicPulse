<?php

namespace App\Models;

use App\Enums\VolunteerTaskStatus;
use Database\Factories\VolunteerTaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['campaign_id', 'title', 'description', 'starts_at', 'ends_at', 'capacity', 'status'])]
class VolunteerTask extends Model
{
    /** @use HasFactory<VolunteerTaskFactory> */
    use HasFactory;

    public const TIMEZONE = 'Europe/Belgrade';

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(VolunteerSkill::class, 'volunteer_task_skill')
            ->withTimestamps();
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
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
            'status' => VolunteerTaskStatus::class,
        ];
    }
}
