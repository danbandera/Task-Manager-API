<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // get project ramdomly
        $project = Project::query()->inRandomOrder()->first();

        return [
            'project_id' => $project->id,
            'created_by' => User::query()->inRandomOrder()->value('id'),
            'assigned_to' => User::query()->inRandomOrder()->value('id'),
            'title' => fake()->name(),
            'description' => fake()->text(),
            'status' => fake()->randomElement(['pending', 'in_progress', 'completed']),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'due_at' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
        ];
    }
}
