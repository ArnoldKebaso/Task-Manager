<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskReorderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_reorders_persist_consecutive_priorities_and_render_in_order(): void
    {
        $this->withoutVite();
        $first = Task::factory()->create(['name' => 'First task', 'priority' => 1]);
        $second = Task::factory()->create(['name' => 'Second task', 'priority' => 2]);
        $third = Task::factory()->create(['name' => 'Third task', 'priority' => 3]);

        foreach ([[$third, $first, $second], [$second, $third, $first]] as $sequence) {
            $ids = array_map(fn (Task $task) => $task->id, $sequence);

            $this->patchJson(route('tasks.reorder', ['project' => $first->project_id]), ['task_ids' => $ids])->assertNoContent();

            foreach ($ids as $index => $id) {
                $this->assertDatabaseHas('tasks', ['id' => $id, 'priority' => $index + 1]);
            }

            $this->get('/tasks')->assertOk()->assertSeeInOrder(array_map(fn (Task $task) => $task->name, $sequence));
        }
    }

    public function test_invalid_orders_leave_all_priorities_unchanged(): void
    {
        $first = Task::factory()->create(['priority' => 1]);
        $second = Task::factory()->create(['priority' => 2]);

        $invalid = [
            [],
            [$second->id],
            [$second->id, $second->id],
            [$second->id, (string) $second->id],
            [$second->id, 999999],
            [$second->id, 'invalid'],
            [$second->id, true],
            [$second->id, 1.5],
            ['one' => $second->id, 'two' => $first->id],
            'invalid',
        ];

        foreach ($invalid as $ids) {
            $this->patchJson(route('tasks.reorder', ['project' => $first->project_id]), ['task_ids' => $ids])->assertUnprocessable();
            $this->assertSame(1, $first->fresh()->priority);
            $this->assertSame(2, $second->fresh()->priority);
        }

        $this->patchJson(route('tasks.reorder', ['project' => $first->project_id]))->assertJsonValidationErrors('task_ids');
    }
}
