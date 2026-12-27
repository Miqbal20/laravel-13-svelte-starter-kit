<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Projects', [
            'projects' => Project::query()
                ->where('user_id', $request->user()->id)
                // Newest first; the id settles rows created in the same second.
                ->latest()
                ->latest('id')
                ->get()
                ->map->toCard(),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        Project::create([...$request->validated(), 'user_id' => $request->user()->id]);

        return $this->done(__('Project created.'));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->ensureOwner($request, $project);
        $project->update($request->validated());

        return $this->done(__('Project updated.'));
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->ensureOwner($request, $project);
        $project->delete();

        return $this->done(__('Project deleted.'));
    }

    /** Someone else's project looks the same as one that does not exist. */
    private function ensureOwner(Request $request, Project $project): void
    {
        abort_unless($project->user_id === $request->user()->id, 404);
    }

    private function done(string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back();
    }
}
