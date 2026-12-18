<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Support\TaskPriorities;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()->orderBy('id')->get();
        $projectId = $request->query('project');

        if ($projectId === null) {
            $project = $projects->firstWhere('name', Project::DEFAULT_NAME);
        } else {
            abort_unless(is_string($projectId) && ctype_digit($projectId), 404);
            $project = $projects->find($projectId);
        }

        abort_if($project === null, 404);
        $tasks = $project->tasks()->ordered()->get();

        return view('tasks.index', compact('projects', 'project', 'tasks'));
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $projectId = $request->validated('project_id');

        DB::transaction(function () use ($request, $projectId) {
            // The parent row serializes ordering changes even when a project has no tasks.
            $project = Project::query()->lockForUpdate()->findOrFail($projectId);
            $project->tasks()->create([
                'name' => $request->validated('name'),
                'priority' => ($project->tasks()->max('priority') ?? 0) + 1,
            ]);
        }, 5);

        return to_route('tasks.index', ['project' => $projectId])->with('status', 'Task added.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(SaveTaskRequest $request, Task $task): RedirectResponse
    {
        DB::transaction(function () use ($request, $task) {
            Task::query()->lockForUpdate()->findOrFail($task->id)->update($request->validated());
        }, 5);

        return to_route('tasks.index', ['project' => $task->project_id])->with('status', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        DB::transaction(function () use ($task) {
            $project = Project::query()->lockForUpdate()->findOrFail($task->project_id);
            $tasks = $project->tasks()->ordered()->get()->keyBy('id');
            abort_unless($tasks->has($task->id), 404);

            $tasks->pull($task->id)->delete();
            TaskPriorities::apply($tasks);
        }, 5);

        return to_route('tasks.index', ['project' => $task->project_id])->with('status', 'Task deleted.');
    }
}
