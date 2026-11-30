<?php

namespace App\Http\Controllers\Organization;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\VolunteerHoursSubmissionStatus;
use App\Enums\VolunteerProfileStatus;
use App\Enums\VolunteerTaskAssignmentStatus;
use App\Enums\VolunteerTaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignVolunteerRequest;
use App\Http\Requests\ReviewVolunteerHoursRequest;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\User;
use App\Models\VolunteerProfile;
use App\Models\VolunteerTask;
use App\Models\VolunteerTaskAssignment;
use App\Services\VolunteerMatchingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class TaskAssignmentController extends Controller
{
    public function store(
        AssignVolunteerRequest $request,
        Organization $organization,
        Campaign $campaign,
        VolunteerTask $task,
        VolunteerMatchingService $matching,
    ): RedirectResponse {
        $profileId = $request->integer('volunteer_profile_id');

        DB::transaction(function () use ($request, $organization, $campaign, $task, $profileId, $matching): void {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('manage', $lockedOrganization);
            $lockedTask = VolunteerTask::query()
                ->whereKey($task->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTask->status !== VolunteerTaskStatus::Open) {
                throw ValidationException::withMessages([
                    'volunteer_profile_id' => __('volunteer.task_management.validation.task_not_open'),
                ]);
            }

            $profile = VolunteerProfile::query()
                ->whereKey($profileId)
                ->lockForUpdate()
                ->firstOrFail();
            $user = User::query()->whereKey($profile->user_id)->lockForUpdate()->firstOrFail();
            $membership = OrganizationMembership::query()
                ->where('organization_id', $lockedOrganization->getKey())
                ->where('user_id', $user->getKey())
                ->lockForUpdate()
                ->first();

            if (
                $profile->status !== VolunteerProfileStatus::Verified
                || ! $user->is_active
                || ! $user->hasVerifiedEmail()
                || $membership?->role !== OrganizationMembershipRole::Volunteer
                || $membership->status !== OrganizationMembershipStatus::Active
            ) {
                throw ValidationException::withMessages([
                    'volunteer_profile_id' => __('volunteer.task_management.member_not_available'),
                ]);
            }

            $assignment = $lockedTask->assignments()
                ->where('volunteer_profile_id', $profile->getKey())
                ->lockForUpdate()
                ->first();

            if (
                $assignment !== null
                && $assignment->status !== VolunteerTaskAssignmentStatus::Declined
            ) {
                throw ValidationException::withMessages([
                    'volunteer_profile_id' => __('volunteer.task_management.already_assigned'),
                ]);
            }

            $occupiedPlaces = $lockedTask->assignments()
                ->whereNotIn('status', [
                    VolunteerTaskAssignmentStatus::Declined->value,
                    VolunteerTaskAssignmentStatus::Cancelled->value,
                ])
                ->count();

            if ($occupiedPlaces >= $lockedTask->capacity) {
                throw ValidationException::withMessages([
                    'volunteer_profile_id' => __('volunteer.task_management.capacity_reached'),
                ]);
            }

            $recommendation = $matching->recommendationFor($lockedTask, $profile);

            if ($assignment === null) {
                $assignment = $lockedTask->assignments()->make();
                $assignment->volunteer_profile_id = $profile->getKey();
            }

            $assignment->forceFill([
                'assigned_by' => $request->user()->getAuthIdentifier(),
                'status' => VolunteerTaskAssignmentStatus::Pending,
                'recommendation_score' => $recommendation['score'],
                'score_breakdown' => $recommendation['breakdown'],
                'responded_at' => null,
                'completed_at' => null,
            ])->save();

            $this->recordAudit($request, $lockedOrganization, 'organization.volunteer_assigned', [
                'campaign_id' => $campaign->getKey(),
                'task_id' => $lockedTask->getKey(),
                'assignment_id' => $assignment->getKey(),
                'volunteer_profile_id' => $profile->getKey(),
                'recommendation_score' => $recommendation['score'],
            ]);
        });

        return to_route('organizations.campaigns.tasks.show', [$organization, $campaign, $task])
            ->with('status', __('volunteer.task_management.assigned'));
    }

    public function reviewHours(
        ReviewVolunteerHoursRequest $request,
        Organization $organization,
        Campaign $campaign,
        VolunteerTask $task,
        VolunteerTaskAssignment $assignment,
    ): RedirectResponse {
        $decision = VolunteerHoursSubmissionStatus::from($request->validated('decision'));

        DB::transaction(function () use ($request, $organization, $task, $assignment, $decision): void {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('manage', $lockedOrganization);
            $lockedTask = VolunteerTask::query()
                ->whereKey($task->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $lockedAssignment = $lockedTask->assignments()
                ->whereKey($assignment->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $submission = $lockedAssignment->hoursSubmission()
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedAssignment->status !== VolunteerTaskAssignmentStatus::HoursSubmitted
                || $submission->status !== VolunteerHoursSubmissionStatus::Pending
            ) {
                throw ValidationException::withMessages([
                    'decision' => __('volunteer.task_management.validation.hours_already_reviewed'),
                ]);
            }

            $reviewedAt = now();
            $submission->forceFill([
                'status' => $decision,
                'reviewed_by' => $request->user()->getAuthIdentifier(),
                'reviewed_at' => $reviewedAt,
            ])->save();
            $lockedAssignment->forceFill([
                'status' => $decision === VolunteerHoursSubmissionStatus::Approved
                    ? VolunteerTaskAssignmentStatus::Completed
                    : VolunteerTaskAssignmentStatus::Accepted,
                'completed_at' => $decision === VolunteerHoursSubmissionStatus::Approved ? $reviewedAt : null,
            ])->save();

            $this->recordAudit($request, $lockedOrganization, 'organization.volunteer_hours_reviewed', [
                'task_id' => $lockedTask->getKey(),
                'assignment_id' => $lockedAssignment->getKey(),
                'hours' => $submission->hours,
                'decision' => $decision->value,
            ]);
        });

        return to_route('organizations.campaigns.tasks.show', [$organization, $campaign, $task])
            ->with('status', __('volunteer.task_management.hours_reviewed'));
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function recordAudit(Request $request, Organization $organization, string $action, array $changes): void
    {
        AuditLog::query()->create([
            'actor_id' => $request->user()->getAuthIdentifier(),
            'action' => $action,
            'target_type' => Organization::class,
            'target_id' => $organization->getKey(),
            'changes' => $changes,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
