<?php

namespace App\Http\Controllers\Organization;

use App\Enums\VolunteerCategory;
use App\Enums\VolunteerTaskAssignmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCampaignRequest;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Municipality;
use App\Models\Organization;
use App\Models\Report;
use App\Models\VolunteerSkill;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CampaignController extends Controller
{
    public function index(Organization $organization): View
    {
        Gate::authorize('manage', $organization);

        return view('organizations.campaigns.index', [
            'organization' => $organization,
            'campaigns' => $organization->campaigns()
                ->with(['municipality:id,name', 'report:id,title'])
                ->withCount('tasks')
                ->latest('created_at')
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function create(Organization $organization): View
    {
        Gate::authorize('manage', $organization);

        $municipalityIds = $organization->municipalities()->pluck('municipalities.id');

        return view('organizations.campaigns.create', [
            'organization' => $organization,
            'municipalities' => Municipality::query()
                ->whereKey($municipalityIds)
                ->orderBy('name')
                ->get(['id', 'name']),
            'reports' => Report::query()
                ->where(function (Builder $query) use ($municipalityIds): void {
                    $query->whereIn('municipality_id', $municipalityIds)
                        ->orWhereNull('municipality_id');
                })
                ->with('municipality:id,name')
                ->latest('created_at')
                ->limit(100)
                ->get(['id', 'title', 'category', 'status', 'municipality_id']),
            'categories' => VolunteerCategory::cases(),
        ]);
    }

    public function store(StoreCampaignRequest $request, Organization $organization): RedirectResponse
    {
        $validated = $request->validated();
        $campaign = DB::transaction(function () use ($request, $organization, $validated): Campaign {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('manage', $lockedOrganization);

            if (! $lockedOrganization->municipalities()->whereKey($validated['municipality_id'])->exists()) {
                throw ValidationException::withMessages([
                    'municipality_id' => __('volunteer.campaigns.validation.municipality_not_served'),
                ]);
            }

            $reportId = $validated['report_id'] ?? null;

            if ($reportId !== null) {
                $report = Report::query()->whereKey($reportId)->firstOrFail();

                if (
                    $report->municipality_id !== null
                    && (int) $report->municipality_id !== (int) $validated['municipality_id']
                ) {
                    throw ValidationException::withMessages([
                        'report_id' => __('volunteer.campaigns.validation.report_municipality_mismatch'),
                    ]);
                }
            }

            $campaign = $lockedOrganization->campaigns()->create([
                'municipality_id' => $validated['municipality_id'],
                'report_id' => $reportId,
                'created_by' => $request->user()->getAuthIdentifier(),
                'category' => VolunteerCategory::from($validated['category']),
                'title' => $validated['title'],
                'description' => $validated['description'],
            ]);

            $this->recordAudit($request, $lockedOrganization, 'organization.campaign_created', [
                'campaign_id' => $campaign->getKey(),
                'title' => $campaign->title,
                'category' => $campaign->category->value,
                'municipality_id' => $campaign->municipality_id,
                'report_id' => $campaign->report_id,
            ]);

            return $campaign;
        });

        return to_route('organizations.campaigns.show', [$organization, $campaign])
            ->with('status', __('volunteer.campaigns.created'));
    }

    public function show(Organization $organization, Campaign $campaign): View
    {
        Gate::authorize('manage', $organization);

        $campaign->load([
            'municipality:id,name',
            'report:id,title,category,status,municipality_id',
            'tasks' => fn ($query) => $query
                ->with('skills:id,slug')
                ->withCount([
                    'assignments as occupied_places_count' => fn (Builder $assignmentQuery): Builder => $assignmentQuery
                        ->whereNotIn('status', [
                            VolunteerTaskAssignmentStatus::Declined->value,
                            VolunteerTaskAssignmentStatus::Cancelled->value,
                        ]),
                ])
                ->orderBy('starts_at')
                ->orderBy('id'),
        ]);

        return view('organizations.campaigns.show', [
            'organization' => $organization,
            'campaign' => $campaign,
            'skills' => VolunteerSkill::query()->where('is_active', true)->orderBy('slug')->get(['id', 'slug']),
        ]);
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
