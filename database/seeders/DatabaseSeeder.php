<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = Category::factory()->count(3)->for($user)->create();
        $project = Project::factory()->for($user)->create();
        $tasks = Task::factory()->count(3)->for($project)->create();

        $tasks->each(function (Task $task) use ($categories): void {
            $task->categories()->attach($categories->modelKeys());
        });
    }
}
