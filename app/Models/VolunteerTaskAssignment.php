<?php

namespace App\Models;

use App\Enums\VolunteerTaskAssignmentStatus;
use Database\Factories\VolunteerTaskAssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['volunteer_task_id', 'volunteer_profile_id', 'assigned_by', 'status', 'recommendation_score', 'score_breakdown', 'responded_at', 'completed_at'])]
class VolunteerTaskAssignment extends Model
{
    /** @use HasFactory<VolunteerTaskAssignmentFactory> */
    use HasFactory;

    public function task(): BelongsTo
    {
        return $this->belongsTo(VolunteerTask::class, 'volunteer_task_id');
    }

    public function volunteerProfile(): BelongsTo
    {
        return $this->belongsTo(VolunteerProfile::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function hoursSubmission(): HasOne
    {
        return $this->hasOne(VolunteerHoursSubmission::class);
    }

    protected function casts(): array
    {
        return [
            'status' => VolunteerTaskAssignmentStatus::class,
            'recommendation_score' => 'decimal:1',
            'score_breakdown' => 'array',
            'responded_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}
