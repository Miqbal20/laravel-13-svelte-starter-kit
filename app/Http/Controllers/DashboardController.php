<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $own = Project::query()->where('user_id', $request->user()->id);

        return Inertia::render('Dashboard', [
            'totalProjects' => (clone $own)->count(),
            'activeProjects' => $own
                ->where('status', '!=', ProjectStatus::Completed)
                ->orderBy('due_date')
                ->limit(3)
                ->get()
                ->map->toCard(),
        ]);
    }
}
