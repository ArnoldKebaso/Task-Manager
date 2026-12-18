<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_name' => ['required', 'string', 'max:255'],
        ]);

        $project = Project::firstOrCreate(['name' => $validated['project_name']]);
        $message = $project->wasRecentlyCreated ? 'Project created.' : 'Project selected.';

        return to_route('tasks.index', ['project' => $project->id])->with('status', $message);
    }
}
