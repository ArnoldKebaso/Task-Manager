<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTasksRequest;
use App\Models\Project;
use App\Support\TaskPriorities;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaskOrderController extends Controller
{
    public function __invoke(ReorderTasksRequest $request): Response
    {
        $ids = $request->validated('task_ids');
        $projectId = $request->validated('project');

        DB::transaction(function () use ($ids, $projectId) {
            $project = Project::query()->lockForUpdate()->findOrFail($projectId);
            $tasks = $project->tasks()->get()->keyBy('id');

            // Validate the complete list under the same project lock as create and delete.
            if (count($ids) !== $tasks->count() || ! $tasks->has($ids)) {
                throw ValidationException::withMessages([
                    'task_ids' => 'The task list changed. Refresh the page and try again.',
                ]);
            }

            TaskPriorities::apply(collect($ids)->map(fn ($id) => $tasks->get($id)));
        }, 5);

        return response()->noContent();
    }
}
