<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_owns_projects_and_categories(): void
    {
        $user = User::factory()->create();
        Project::factory()->count(2)->for($user)->create();
        Category::factory()->count(2)->for($user)->create();

        $this->assertSame(2, $user->projects()->count());
        $this->assertSame(2, $user->categories()->count());
    }

    public function test_project_owns_tasks_and_task_can_have_multiple_categories(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->for($project)->create();
        $categories = Category::factory()->count(2)->for($project->user)->create();

        $task->categories()->attach($categories->modelKeys());

        $this->assertTrue($project->is($task->project));
        $this->assertSame(1, $project->tasks()->count());
        $this->assertSame(2, $task->categories()->count());
        $this->assertSame(1, $categories->firstOrFail()->tasks()->count());
    }
}
