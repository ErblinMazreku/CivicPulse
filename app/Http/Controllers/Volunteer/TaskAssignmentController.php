<?php

namespace App\Http\Controllers\Volunteer;

use App\Enums\VolunteerHoursSubmissionStatus;
use App\Enums\VolunteerTaskAssignmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RespondToTaskAssignmentRequest;
use App\Http\Requests\SubmitVolunteerHoursRequest;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\VolunteerTaskAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class TaskAssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->volunteerProfile()->first();
        $assignments = $profile === null
            ? collect()
            : $profile->assignments()
                ->with([
                    'task.campaign.organization:id,name',
                    'task.campaign.municipality:id,name',
                    'hoursSubmission',
                ])
                ->latest('created_at')
                ->latest('id')
                ->paginate(15);

        return view('volunteer.assignments.index', [
            'profile' => $profile,
            'assignments' => $assignments,
        ]);
    }

    public function respond(
        RespondToTaskAssignmentRequest $request,
        VolunteerTaskAssignment $assignment,
    ): RedirectResponse {
        $response = VolunteerTaskAssignmentStatus::from($request->validated('response'));

        DB::transaction(function () use ($request, $assignment, $response): void {
            $lockedAssignment = VolunteerTaskAssignment::query()
                ->whereKey($assignment->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('respond', $lockedAssignment);
            $lockedAssignment->forceFill([
                'status' => $response,
                'responded_at' => now(),
            ])->save();

            $this->recordOrganizationAudit($request, $lockedAssignment, 'volunteer.assignment_responded', [
                'assignment_id' => $lockedAssignment->getKey(),
                'response' => $response->value,
            ]);
        });

        return to_route('volunteer.assignments.index')
            ->with('status', __('volunteer.tasks.response_saved'));
    }

    public function submitHours(
        SubmitVolunteerHoursRequest $request,
        VolunteerTaskAssignment $assignment,
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $assignment, $validated): void {
            $lockedAssignment = VolunteerTaskAssignment::query()
                ->whereKey($assignment->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('submitHours', $lockedAssignment);
            $submission = $lockedAssignment->hoursSubmission()
                ->lockForUpdate()
                ->first();

            if (
                $submission !== null
                && $submission->status !== VolunteerHoursSubmissionStatus::Rejected
            ) {
                throw ValidationException::withMessages([
                    'hours' => __('volunteer.hours.validation.submission_unavailable'),
                ]);
            }

            $values = [
                'hours' => $validated['hours'],
                'notes' => $validated['notes'] ?? null,
                'status' => VolunteerHoursSubmissionStatus::Pending,
                'submitted_at' => now(),
                'reviewed_by' => null,
                'reviewed_at' => null,
            ];

            if ($submission === null) {
                $submission = $lockedAssignment->hoursSubmission()->make();
            }

            $submission->forceFill($values)->save();
            $lockedAssignment->forceFill([
                'status' => VolunteerTaskAssignmentStatus::HoursSubmitted,
            ])->save();

            $this->recordOrganizationAudit($request, $lockedAssignment, 'volunteer.hours_submitted', [
                'assignment_id' => $lockedAssignment->getKey(),
                'hours' => $submission->hours,
            ]);
        });

        return to_route('volunteer.assignments.index')
            ->with('status', __('volunteer.tasks.hours_submitted'));
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function recordOrganizationAudit(
        Request $request,
        VolunteerTaskAssignment $assignment,
        string $action,
        array $changes,
    ): void {
        $organizationId = $assignment->task()->with('campaign')->firstOrFail()->campaign->organization_id;

        AuditLog::query()->create([
            'actor_id' => $request->user()->getAuthIdentifier(),
            'action' => $action,
            'target_type' => Organization::class,
            'target_id' => $organizationId,
            'changes' => $changes,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
