<?php

namespace App\Support;

use App\Models\Task;

class TaskPriorities
{
    /** @param iterable<Task> $tasks */
    public static function apply(iterable $tasks): void
    {
        $priority = 1;

        foreach ($tasks as $task) {
            if ($task->priority !== $priority) {
                $task->update(['priority' => $priority]);
            }

            $priority++;
        }
    }
}
