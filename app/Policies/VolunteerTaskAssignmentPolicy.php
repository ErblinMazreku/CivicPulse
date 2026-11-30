<?php

namespace App\Policies;

use App\Enums\VolunteerTaskAssignmentStatus;
use App\Enums\VolunteerTaskStatus;
use App\Models\User;
use App\Models\VolunteerTaskAssignment;
use Illuminate\Auth\Access\Response;

class VolunteerTaskAssignmentPolicy
{
    public function view(User $user, VolunteerTaskAssignment $assignment): Response
    {
        return $this->isOwner($user, $assignment)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function respond(User $user, VolunteerTaskAssignment $assignment): Response
    {
        if (! $this->isOwner($user, $assignment)) {
            return Response::denyAsNotFound();
        }

        return $assignment->status === VolunteerTaskAssignmentStatus::Pending
            && $assignment->task->status === VolunteerTaskStatus::Open
            ? Response::allow()
            : Response::deny(__('volunteer.assignments.validation.response_unavailable'));
    }

    public function submitHours(User $user, VolunteerTaskAssignment $assignment): Response
    {
        if (! $this->isOwner($user, $assignment)) {
            return Response::denyAsNotFound();
        }

        return $assignment->status === VolunteerTaskAssignmentStatus::Accepted
            && $assignment->task->status === VolunteerTaskStatus::Open
            && $assignment->task->ends_at->isPast()
            ? Response::allow()
            : Response::deny(__('volunteer.hours.validation.submission_unavailable'));
    }

    private function isOwner(User $user, VolunteerTaskAssignment $assignment): bool
    {
        return (int) $assignment->volunteerProfile->user_id === (int) $user->getKey()
            && $user->is_active
            && $user->hasVerifiedEmail();
    }
}
