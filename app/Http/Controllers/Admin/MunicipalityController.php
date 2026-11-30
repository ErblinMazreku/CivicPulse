<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMunicipalityRequest;
use App\Models\AuditLog;
use App\Models\Municipality;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class MunicipalityController extends Controller
{
    public function index(): View
    {
        return view('admin.municipalities.index', [
            'municipalities' => Municipality::query()
                ->withCount(['users', 'reports'])
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function store(StoreMunicipalityRequest $request): RedirectResponse
    {
        $municipality = DB::transaction(function () use ($request): Municipality {
            $municipality = Municipality::query()->create($request->validated());

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'municipality.created',
                'target_type' => Municipality::class,
                'target_id' => $municipality->getKey(),
                'changes' => [
                    'before' => [],
                    'after' => ['name' => $municipality->name],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $municipality;
        });

        return to_route('admin.municipalities.index')
            ->with('status', __('admin.municipalities.created', ['name' => $municipality->name]));
    }
}
