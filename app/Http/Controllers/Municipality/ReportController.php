<?php

namespace App\Http\Controllers\Municipality;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMunicipalityReportStatusRequest;
use App\Models\AuditLog;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function updateStatus(UpdateMunicipalityReportStatusRequest $request, Report $report): RedirectResponse
    {
        $newStatus = ReportStatus::from($request->validated('status'));
        $previousStatus = $report->status;

        if ($previousStatus === $newStatus) {
            return back()->with('status', __('municipality.reports.unchanged'));
        }

        DB::transaction(function () use ($request, $report, $newStatus, $previousStatus): void {
            $report->forceFill(['status' => $newStatus])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'report.updated',
                'target_type' => Report::class,
                'target_id' => $report->getKey(),
                'changes' => [
                    'before' => ['status' => $previousStatus->value],
                    'after' => ['status' => $newStatus->value],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('status', __('municipality.reports.updated'));
    }
}
