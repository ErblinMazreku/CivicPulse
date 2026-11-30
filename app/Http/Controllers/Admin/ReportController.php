<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportCategory;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReportManagementRequest;
use App\Models\AuditLog;
use App\Models\Municipality;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Report::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::enum(ReportCategory::class)],
            'status' => ['nullable', Rule::enum(ReportStatus::class)],
            'priority' => ['nullable', Rule::enum(ReportPriority::class)],
        ]);

        $reports = Report::query()
            ->select(['id', 'category', 'title', 'address', 'municipality_id', 'status', 'priority', 'created_at'])
            ->with('municipality:id,name')
            ->when($filters['search'] ?? null, fn (Builder $query, string $search): Builder => $query->where('title', 'like', '%'.$search.'%'))
            ->when($filters['location'] ?? null, fn (Builder $query, string $location): Builder => $query->where('address', 'like', '%'.$location.'%'))
            ->when($filters['category'] ?? null, fn (Builder $query, string $category): Builder => $query->where('category', $category))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where('status', $status))
            ->when($filters['priority'] ?? null, fn (Builder $query, string $priority): Builder => $query->where('priority', $priority))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'categories' => ReportCategory::cases(),
            'statuses' => ReportStatus::cases(),
            'priorities' => ReportPriority::cases(),
            'municipalities' => Municipality::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function update(UpdateReportManagementRequest $request, Report $report): RedirectResponse
    {
        $validated = $request->validated();
        $newStatus = ReportStatus::from($validated['status']);
        $newPriority = ReportPriority::from($validated['priority']);
        $previousStatus = $report->status;
        $previousPriority = $report->priority;
        $previousMunicipalityId = $report->municipality_id === null ? null : (int) $report->municipality_id;
        $newMunicipalityId = array_key_exists('municipality_id', $validated)
            ? ($validated['municipality_id'] === null ? null : (int) $validated['municipality_id'])
            : $previousMunicipalityId;
        $before = [];
        $after = [];

        if ($previousStatus !== $newStatus) {
            $before['status'] = $previousStatus->value;
            $after['status'] = $newStatus->value;
        }

        if ($previousPriority !== $newPriority) {
            $before['priority'] = $previousPriority->value;
            $after['priority'] = $newPriority->value;
        }

        if ($previousMunicipalityId !== $newMunicipalityId) {
            $before['municipality_id'] = $previousMunicipalityId;
            $after['municipality_id'] = $newMunicipalityId;
        }

        if ($before === []) {
            return back()->with('status', __('admin.reports.unchanged'));
        }

        DB::transaction(function () use ($request, $report, $newStatus, $newPriority, $newMunicipalityId, $before, $after): void {
            $report->forceFill([
                'status' => $newStatus,
                'priority' => $newPriority,
                'municipality_id' => $newMunicipalityId,
            ])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'report.updated',
                'target_type' => Report::class,
                'target_id' => $report->getKey(),
                'changes' => [
                    'before' => $before,
                    'after' => $after,
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('status', __('admin.reports.updated'));
    }
}
