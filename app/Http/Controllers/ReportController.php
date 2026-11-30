<?php

namespace App\Http\Controllers;

use App\Enums\ReportCategory;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $reports = Report::query()
            ->latest('created_at')
            ->latest('id')
            ->paginate(12);

        return view('reports.index', compact('reports'));
    }

    public function create(): View
    {
        return view('reports.create', [
            'categories' => ReportCategory::cases(),
        ]);
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $report = Report::query()->create($request->validated());

        return to_route('reports.show', $report)
            ->with('status', __('Raportimi u dërgua me sukses.'));
    }

    public function show(Report $report): View
    {
        return view('reports.show', compact('report'));
    }
}
