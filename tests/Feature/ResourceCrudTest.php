<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ResourceCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_can_create_update_and_delete_a_project(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = $this->postJson('/api/projects', [
            'title' => 'API do desafio',
            'description' => 'Implementação em Laravel',
        ]);

        $project->assertCreated()->assertJsonPath('data.title', 'API do desafio');
        $this->assertDatabaseHas('projects', [
            'user_id' => $user->id,
            'title' => 'API do desafio',
        ]);

        $projectId = $project->json('data.id');

        $this->patchJson("/api/projects/{$projectId}", ['title' => 'API concluída'])
            ->assertOk()
            ->assertJsonPath('data.title', 'API concluída');
        $this->deleteJson("/api/projects/{$projectId}")->assertNoContent();

        $this->assertDatabaseMissing('projects', ['id' => $projectId]);
    }

    public function test_user_can_manage_categories_and_tasks_with_filters(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user)->create();
        Sanctum::actingAs($user);

        $category = $this->postJson('/api/categories', ['description' => 'Backend']);
        $category->assertCreated()->assertJsonPath('data.description', 'Backend');
        $categoryId = $category->json('data.id');

        $task = $this->postJson('/api/tasks', [
            'project_id' => $project->id,
            'title' => 'Criar autenticação',
            'description' => 'Usar Sanctum',
            'status' => 'em_andamento',
            'priority' => 'alta',
            'due_date' => '2027-01-10 12:00:00',
            'category_ids' => [$categoryId],
            'assignees' => [['name' => 'Marina Costa']],
        ]);

        $task->assertCreated()
            ->assertJsonPath('data.title', 'Criar autenticação')
            ->assertJsonPath('data.categories.0.id', $categoryId)
            ->assertJsonPath('data.assignees.0.name', 'Marina Costa');
        $this->assertDatabaseHas('category_task', [
            'category_id' => $categoryId,
            'task_id' => $task->json('data.id'),
        ]);
        $this->assertDatabaseHas('task_assignees', [
            'task_id' => $task->json('data.id'),
            'name' => 'Marina Costa',
        ]);

        Task::factory()->for($project)->create([
            'title' => 'Tarefa concluída',
            'status' => 'concluida',
            'priority' => 'baixa',
            'due_date' => '2027-01-11 12:00:00',
        ]);

        $this->getJson('/api/tasks?status=em_andamento&priority=alta')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Criar autenticação'])
            ->assertJsonMissing(['title' => 'Tarefa concluída']);

        $taskId = $task->json('data.id');
        $this->patchJson("/api/tasks/{$taskId}", [
            'status' => 'concluida',
            'category_ids' => [],
            'assignees' => [['name' => 'Thiago Moura']],
        ])
            ->assertOk()
            ->assertJsonPath('data.status', 'concluida')
            ->assertJsonCount(0, 'data.categories')
            ->assertJsonPath('data.assignees.0.name', 'Thiago Moura');

        $this->deleteJson("/api/tasks/{$taskId}")->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $taskId]);
    }

    public function test_task_creation_rejects_invalid_or_foreign_relationships(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user)->create();
        $foreignUser = User::factory()->create();
        $foreignCategory = Category::factory()->for($foreignUser)->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/tasks', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['project_id', 'title', 'status', 'priority', 'due_date']);
        $this->postJson('/api/tasks', [
            'project_id' => $project->id,
            'title' => 'Não pode usar categoria externa',
            'status' => 'pendente',
            'priority' => 'media',
            'due_date' => '2027-01-10 12:00:00',
            'category_ids' => [$foreignCategory->id],
        ])->assertForbidden();

        $this->assertDatabaseMissing('tasks', ['title' => 'Não pode usar categoria externa']);
    }
}
