<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_loads_and_displays_tasks_in_priority_order(): void
    {
        $this->withoutVite();

        $this->get('/')->assertRedirect('/tasks');
        $this->get('/tasks')->assertOk()->assertSee('No tasks yet');

        Task::factory()->create(['name' => 'Second in list', 'priority' => 2]);
        Task::factory()->create(['name' => 'First in list', 'priority' => 1]);

        $this->get('/tasks')->assertOk()->assertSeeInOrder(['First in list', 'Second in list']);
    }

    public function test_create_trims_the_name_and_appends_a_timestamped_task(): void
    {
        $first = Task::factory()->create(['priority' => 1]);

        $this->post('/tasks', ['name' => '  New task  ', 'priority' => 100, 'project_id' => $first->project_id])
            ->assertRedirect(route('tasks.index', ['project' => $first->project_id]))
            ->assertSessionHas('status');

        $task = Task::where('name', 'New task')->sole();
        $this->assertSame(2, $task->priority);
        $this->assertNotNull($task->created_at);
        $this->assertNotNull($task->updated_at);
    }

    public function test_create_and_update_validate_names(): void
    {
        $task = Task::factory()->create();

        foreach (['  ', str_repeat('a', 256), ['invalid']] as $name) {
            $this->post('/tasks', ['name' => $name, 'project_id' => $task->project_id])->assertSessionHasErrors('name');
            $this->put("/tasks/{$task->id}", ['name' => $name])->assertSessionHasErrors('name');
        }

        $this->assertDatabaseCount('tasks', 1);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'name' => $task->name]);
    }

    public function test_edit_retains_priority_and_updates_the_timestamp(): void
    {
        $this->withoutVite();
        $task = Task::factory()->create(['priority' => 2]);
        $previousUpdate = $task->updated_at;

        $this->get("/tasks/{$task->id}/edit")->assertOk()->assertSee($task->name);
        $this->travel(10)->seconds();

        $this->put("/tasks/{$task->id}", ['name' => 'Renamed', 'priority' => 1])
            ->assertRedirect(route('tasks.index', ['project' => $task->project_id]))
            ->assertSessionHas('status');

        $task->refresh();
        $this->assertSame('Renamed', $task->name);
        $this->assertSame(2, $task->priority);
        $this->assertTrue($task->updated_at->gt($previousUpdate));
    }

    public function test_delete_normalizes_remaining_priorities_and_next_create_appends(): void
    {
        $first = Task::factory()->create(['priority' => 1]);
        $middle = Task::factory()->create(['priority' => 2]);
        $last = Task::factory()->create(['priority' => 3]);

        $this->delete("/tasks/{$middle->id}")->assertRedirect(route('tasks.index', ['project' => $first->project_id]));
        $this->assertModelMissing($middle);
        $this->assertSame(1, $first->fresh()->priority);
        $this->assertSame(2, $last->fresh()->priority);

        $this->post('/tasks', ['name' => 'Next task', 'project_id' => $first->project_id])->assertRedirect(route('tasks.index', ['project' => $first->project_id]));
        $this->assertDatabaseHas('tasks', ['name' => 'Next task', 'priority' => 3]);
    }

    public function test_missing_tasks_return_not_found(): void
    {
        $this->get('/tasks/999/edit')->assertNotFound();
        $this->put('/tasks/999', ['name' => 'Update'])->assertNotFound();
        $this->delete('/tasks/999')->assertNotFound();
    }
}
