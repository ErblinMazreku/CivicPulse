<?php

namespace App\Http\Controllers\Municipality;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $municipality = $request->user()->municipality;
        $reportsQuery = Report::query()
            ->when(
                $municipality,
                fn (Builder $query): Builder => $query->where('municipality_id', $municipality->getKey()),
                fn (Builder $query): Builder => $query->whereIn('id', []),
            );
        $openStatuses = [
            ReportStatus::Submitted->value,
            ReportStatus::InReview->value,
            ReportStatus::Approved->value,
            ReportStatus::Assigned->value,
            ReportStatus::InProgress->value,
        ];

        $metrics = [
            'total_reports' => (clone $reportsQuery)->count(),
            'open_reports' => (clone $reportsQuery)->whereIn('status', $openStatuses)->count(),
            'in_progress_reports' => (clone $reportsQuery)->where('status', ReportStatus::InProgress->value)->count(),
            'resolved_reports' => (clone $reportsQuery)->where('status', ReportStatus::Resolved)->count(),
        ];

        $reports = (clone $reportsQuery)
            ->select(['id', 'category', 'title', 'address', 'status', 'priority', 'created_at'])
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        return view('municipality.dashboard', [
            'municipality' => $municipality,
            'metrics' => $metrics,
            'reports' => $reports,
            'statuses' => ReportStatus::cases(),
        ]);
    }
}
