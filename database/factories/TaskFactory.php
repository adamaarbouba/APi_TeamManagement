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
        return [
            'project_id' => Project::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement(['To Do', 'In Progress', 'Done']),
            'priority' => $this->faker->randomElement(['Low', 'Medium', 'High']),
            'assigned_to' => User::factory(),
            'deadline' => $this->faker->dateTimeBetween('now', '+1 month'),
            'time_spent' => $this->faker->numberBetween(0, 480),
        ];
    }
}
