<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => fn () => Project::where('name', Project::DEFAULT_NAME)->firstOrFail()->id,
            'name' => fake()->sentence(3),
            'priority' => 1,
        ];
    }
}
