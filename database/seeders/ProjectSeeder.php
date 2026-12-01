<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::factory(10)->create()->each(function (Project $project) {
            $owner = User::findOrFail($project->created_by);

            $project->users()->attach($owner->id, ['role' => 'owner']);

            $members = User::whereKeyNot($owner->id)
                ->inRandomOrder()
                ->limit(3)
                ->get();

            foreach ($members as $member) {
                $project->users()->attach($member->id, [
                    'role' => fake()->randomElement(['admin', 'member']),
                ]);
            }
        });
    }
}
