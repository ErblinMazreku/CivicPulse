<?php

namespace App\Models;

use App\Enums\VolunteerHoursSubmissionStatus;
use Database\Factories\VolunteerHoursSubmissionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['volunteer_task_assignment_id', 'hours', 'notes', 'status', 'submitted_at', 'reviewed_by', 'reviewed_at'])]
class VolunteerHoursSubmission extends Model
{
    /** @use HasFactory<VolunteerHoursSubmissionFactory> */
    use HasFactory;

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(VolunteerTaskAssignment::class, 'volunteer_task_assignment_id');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    protected function casts(): array
    {
        return [
            'hours' => 'decimal:2',
            'status' => VolunteerHoursSubmissionStatus::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }
}
