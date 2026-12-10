<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAuthorizationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_can_register_access_profile_and_logout(): void
    {
        $registration = $this->postJson('/api/register', [
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $token = $registration->json('token');

        $registration->assertCreated()->assertJsonPath('data.email', 'ana@example.com');
        $this->assertIsString($token);

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'ana@example.com');

        $this->withToken($token)->postJson('/api/logout')->assertNoContent();

        $user = User::query()->where('email', 'ana@example.com')->firstOrFail();

        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_api_resources_require_authentication(): void
    {
        $this->getJson('/api/projects')->assertUnauthorized();
        $this->getJson('/api/tasks')->assertUnauthorized();
        $this->getJson('/api/categories')->assertUnauthorized();
    }

    public function test_user_cannot_view_another_users_resources(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner)->create();
        $task = Task::factory()->for($project)->create();
        $category = Category::factory()->for($owner)->create();
        $otherUser = User::factory()->create();

        Sanctum::actingAs($otherUser);

        $this->getJson("/api/projects/{$project->id}")->assertForbidden();
        $this->getJson("/api/tasks/{$task->id}")->assertForbidden();
        $this->getJson("/api/categories/{$category->id}")->assertForbidden();
    }

    public function test_user_lists_only_owned_resources(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user)->create(['title' => 'Projeto da Ana']);
        $task = Task::factory()->for($project)->create(['title' => 'Tarefa da Ana']);
        $category = Category::factory()->for($user)->create(['description' => 'Categoria da Ana']);
        $otherUser = User::factory()->create();
        $otherProject = Project::factory()->for($otherUser)->create(['title' => 'Projeto externo']);
        Task::factory()->for($otherProject)->create(['title' => 'Tarefa externa']);
        Category::factory()->for($otherUser)->create(['description' => 'Categoria externa']);

        Sanctum::actingAs($user);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Projeto da Ana'])
            ->assertJsonMissing(['title' => 'Projeto externo']);
        $this->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Tarefa da Ana'])
            ->assertJsonMissing(['title' => 'Tarefa externa']);
        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonFragment(['description' => 'Categoria da Ana'])
            ->assertJsonMissing(['description' => 'Categoria externa']);

        $this->assertModelExists($task);
        $this->assertModelExists($category);
    }
}
