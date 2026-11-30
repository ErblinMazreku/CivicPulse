<?php

namespace App\Http\Controllers\Organization;

use App\Enums\VolunteerTaskAssignmentStatus;
use App\Enums\VolunteerTaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVolunteerTaskRequest;
use App\Http\Requests\UpdateVolunteerTaskStatusRequest;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Organization;
use App\Models\VolunteerTask;
use App\Services\VolunteerMatchingService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class VolunteerTaskController extends Controller
{
    public function show(
        Organization $organization,
        Campaign $campaign,
        VolunteerTask $task,
        VolunteerMatchingService $matching,
    ): View {
        Gate::authorize('manage', $organization);
        $task->load([
            'campaign.municipality:id,name',
            'campaign.report:id,title',
            'skills:id,slug',
            'assignments' => fn ($query) => $query
                ->with([
                    'volunteerProfile.user:id,name,email',
                    'volunteerProfile.municipalities:id,name',
                    'hoursSubmission.reviewedBy:id,name',
                ])
                ->latest('created_at')
                ->latest('id'),
        ]);
        $task->loadCount([
            'assignments as occupied_places_count' => fn ($query) => $query
                ->whereNotIn('status', [
                    VolunteerTaskAssignmentStatus::Declined->value,
                    VolunteerTaskAssignmentStatus::Cancelled->value,
                ]),
        ]);

        return view('organizations.tasks.show', [
            'organization' => $organization,
            'campaign' => $campaign,
            'task' => $task,
            'recommendations' => $task->status === VolunteerTaskStatus::Open
                ? $matching->recommendations($task)
                : collect(),
            'statusOptions' => [
                VolunteerTaskStatus::Completed,
                VolunteerTaskStatus::Cancelled,
            ],
        ]);
    }

    public function store(
        StoreVolunteerTaskRequest $request,
        Organization $organization,
        Campaign $campaign,
    ): RedirectResponse {
        $validated = $request->validated();
        $task = DB::transaction(function () use ($request, $organization, $campaign, $validated): VolunteerTask {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('manage', $lockedOrganization);
            $lockedCampaign = Campaign::query()
                ->whereKey($campaign->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $task = $lockedCampaign->tasks()->create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'starts_at' => CarbonImmutable::createFromFormat(
                    'Y-m-d\TH:i',
                    $validated['starts_at'],
                    VolunteerTask::TIMEZONE,
                )->utc(),
                'ends_at' => CarbonImmutable::createFromFormat(
                    'Y-m-d\TH:i',
                    $validated['ends_at'],
                    VolunteerTask::TIMEZONE,
                )->utc(),
                'capacity' => $validated['capacity'],
                'status' => VolunteerTaskStatus::Open,
            ]);
            $task->skills()->sync($validated['skill_ids'] ?? []);

            $this->recordAudit($request, $lockedOrganization, 'organization.task_created', [
                'campaign_id' => $lockedCampaign->getKey(),
                'task_id' => $task->getKey(),
                'title' => $task->title,
                'starts_at' => $task->starts_at->toIso8601String(),
                'ends_at' => $task->ends_at->toIso8601String(),
                'capacity' => $task->capacity,
            ]);

            return $task;
        });

        return to_route('organizations.campaigns.tasks.show', [$organization, $campaign, $task])
            ->with('status', __('volunteer.task_management.created'));
    }

    public function updateStatus(
        UpdateVolunteerTaskStatusRequest $request,
        Organization $organization,
        Campaign $campaign,
        VolunteerTask $task,
    ): RedirectResponse {
        $newStatus = VolunteerTaskStatus::from($request->validated('status'));
        $updated = DB::transaction(function () use ($request, $organization, $task, $newStatus): bool {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('manage', $lockedOrganization);
            $lockedTask = VolunteerTask::query()
                ->whereKey($task->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTask->status === $newStatus) {
                return false;
            }

            if ($lockedTask->status !== VolunteerTaskStatus::Open) {
                throw ValidationException::withMessages([
                    'status' => __('volunteer.task_management.validation.status_transition_invalid'),
                ]);
            }

            $activeStatuses = ['pending', 'accepted', 'hours_submitted'];
            $hasHoursAwaitingReview = $lockedTask->assignments()
                ->where('status', 'hours_submitted')
                ->exists();
            $hasUnresolvedAssignments = $lockedTask->assignments()
                ->whereIn('status', $activeStatuses)
                ->exists();

            if (
                ($newStatus === VolunteerTaskStatus::Completed && $hasUnresolvedAssignments)
                || ($newStatus === VolunteerTaskStatus::Cancelled && $hasHoursAwaitingReview)
            ) {
                throw ValidationException::withMessages([
                    'status' => __('volunteer.task_management.validation.status_transition_invalid'),
                ]);
            }

            $lockedTask->forceFill(['status' => $newStatus])->save();

            if ($newStatus === VolunteerTaskStatus::Cancelled) {
                $lockedTask->assignments()
                    ->whereIn('status', ['pending', 'accepted'])
                    ->update(['status' => 'cancelled']);
            }

            $this->recordAudit($request, $lockedOrganization, 'organization.task_status_changed', [
                'task_id' => $lockedTask->getKey(),
                'before' => ['status' => VolunteerTaskStatus::Open->value],
                'after' => ['status' => $newStatus->value],
            ]);

            return true;
        });

        return to_route('organizations.campaigns.tasks.show', [$organization, $campaign, $task])
            ->with('status', $updated
                ? __('volunteer.task_management.status_updated')
                : __('volunteer.task_management.status_unchanged'));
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
