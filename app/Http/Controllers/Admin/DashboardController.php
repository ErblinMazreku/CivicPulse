<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrganizationStatus;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Enums\VolunteerProfileStatus;
use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use LogicException;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $startOfPeriod = now()->startOfMonth()->subMonths(5);
        $monthExpression = match (DB::connection()->getDriverName()) {
            'mysql', 'mariadb' => "DATE_FORMAT(created_at, '%Y-%m')",
            'pgsql' => "to_char(created_at, 'YYYY-MM')",
            'sqlite' => "strftime('%Y-%m', created_at)",
            default => throw new LogicException('Monthly administration metrics are not supported by this database driver.'),
        };

        $newUsersByMonth = User::query()
            ->where('created_at', '>=', $startOfPeriod)
            ->selectRaw($monthExpression.' as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $reportsByMonth = Report::query()
            ->where('created_at', '>=', $startOfPeriod)
            ->selectRaw($monthExpression.' as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $months = collect(range(0, 5))
            ->map(fn (int $offset): Carbon => $startOfPeriod->copy()->addMonths($offset))
            ->map(fn (Carbon $month): array => [
                'label' => $month->translatedFormat('M Y'),
                'users' => (int) $newUsersByMonth->get($month->format('Y-m'), 0),
                'reports' => (int) $reportsByMonth->get($month->format('Y-m'), 0),
            ]);

        $openStatuses = [
            ReportStatus::Submitted->value,
            ReportStatus::InReview->value,
            ReportStatus::Approved->value,
            ReportStatus::Assigned->value,
            ReportStatus::InProgress->value,
        ];

        return view('admin.dashboard', [
            'metrics' => [
                'users' => User::query()->count(),
                'organizations' => Organization::query()->count(),
                'pending_applications' => Organization::query()
                    ->where('status', OrganizationStatus::Pending->value)
                    ->count(),
                'volunteers' => User::query()
                    ->where('is_active', true)
                    ->where(function (Builder $query): void {
                        $query->where('role', UserRole::Volunteer->value)
                            ->orWhereHas('volunteerProfile', fn (Builder $profiles): Builder => $profiles
                                ->where('status', VolunteerProfileStatus::Verified->value));
                    })
                    ->count(),
                'reports' => Report::query()->count(),
                'open_reports' => Report::query()->whereIn('status', $openStatuses)->count(),
                'resolved_reports' => Report::query()->where('status', ReportStatus::Resolved->value)->count(),
            ],
            'monthlyActivity' => $months,
            'recentUsers' => User::query()
                ->select(['id', 'name', 'email', 'role', 'created_at'])
                ->latest('created_at')
                ->latest('id')
                ->limit(5)
                ->get(),
            'recentReports' => Report::query()
                ->select(['id', 'category', 'title', 'address', 'status', 'created_at'])
                ->latest('created_at')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
