<?php

namespace Database\Factories;

use App\Models\Task;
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
        return [
            'project_id' => fake()->numberBetween(1, 10),
            'created_by' => fake()->numberBetween(1, 10),
            'assigned_to' => fake()->numberBetween(1, 10),
            'title' => fake()->name(),
            'description' => fake()->text(),
            'status' => fake()->randomElement(['pending', 'in progress', 'completed']),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'due_at' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
        ];
    }
}
