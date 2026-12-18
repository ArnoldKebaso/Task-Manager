<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTasksTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_project_is_provisioned_and_new_projects_can_be_selected(): void
    {
        $this->withoutVite();
        $this->assertDatabaseHas('projects', ['name' => 'Default']);

        $response = $this->post('/projects', ['project_name' => '  Second project  ']);
        $project = Project::where('name', 'Second project')->sole();
        $response->assertRedirect(route('tasks.index', ['project' => $project->id]));
        $this->get(route('tasks.index', ['project' => $project->id]))
            ->assertOk()
            ->assertSee('No tasks yet');

        $this->post('/projects', ['project_name' => '   '])->assertSessionHasErrors('project_name');
        $this->get('/tasks?project=999')->assertNotFound();
        $this->get('/tasks?project[]=1')->assertNotFound();
    }

    public function test_task_creation_appends_within_the_project_and_lists_are_filtered(): void
    {
        $this->withoutVite();
        $defaultTask = Task::factory()->create(['name' => 'Default task']);
        $project = Project::create(['name' => 'Other project']);

        foreach (['Other first', 'Other second'] as $name) {
            $this->post('/tasks', ['name' => $name, 'project_id' => $project->id])
                ->assertRedirect(route('tasks.index', ['project' => $project->id]));
        }

        $this->assertDatabaseHas('tasks', ['name' => 'Other first', 'project_id' => $project->id, 'priority' => 1]);
        $this->assertDatabaseHas('tasks', ['name' => 'Other second', 'project_id' => $project->id, 'priority' => 2]);
        $this->assertSame(1, $defaultTask->fresh()->priority);

        $this->get('/tasks')->assertSee('Default task')->assertDontSee('Other first');
        $this->get(route('tasks.index', ['project' => $project->id]))
            ->assertSeeInOrder(['Other first', 'Other second'])
            ->assertDontSee('Default task');

        $this->post('/tasks', ['name' => 'Invalid project task', 'project_id' => 999])
            ->assertSessionHasErrors('project_id');
        $this->assertDatabaseMissing('tasks', ['name' => 'Invalid project task']);
    }

    public function test_cross_project_reorder_is_rejected_and_valid_changes_stay_in_scope(): void
    {
        $defaultFirst = Task::factory()->create();
        $defaultSecond = Task::factory()->create(['priority' => 2]);
        $other = Project::create(['name' => 'Other project']);
        $otherFirst = Task::factory()->for($other)->create();
        $otherSecond = Task::factory()->for($other)->create(['priority' => 2]);
        $url = route('tasks.reorder', ['project' => $other->id]);

        $this->patchJson($url, ['task_ids' => [$otherSecond->id, $defaultFirst->id]])
            ->assertJsonValidationErrors('task_ids');
        $this->assertSame(1, $otherFirst->fresh()->priority);
        $this->assertSame(2, $otherSecond->fresh()->priority);

        $this->patchJson($url, ['task_ids' => [$otherSecond->id, $otherFirst->id]])->assertNoContent();
        $this->assertSame(2, $otherFirst->fresh()->priority);
        $this->assertSame(1, $otherSecond->fresh()->priority);

        $this->delete(route('tasks.destroy', $otherSecond))
            ->assertRedirect(route('tasks.index', ['project' => $other->id]));
        $this->assertModelMissing($otherSecond);
        $this->assertSame(1, $otherFirst->fresh()->priority);
        $this->assertSame(1, $defaultFirst->fresh()->priority);
        $this->assertSame(2, $defaultSecond->fresh()->priority);
    }
}
