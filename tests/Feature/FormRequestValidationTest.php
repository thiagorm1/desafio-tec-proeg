<?php

namespace Tests\Feature;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class FormRequestValidationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_project_and_category_require_descriptions_in_the_expected_format(): void
    {
        $projectValidator = Validator::make(['title' => ''], (new StoreProjectRequest)->rules());
        $categoryValidator = Validator::make([], (new StoreCategoryRequest)->rules());

        $this->assertTrue($projectValidator->fails());
        $this->assertArrayHasKey('title', $projectValidator->errors()->toArray());
        $this->assertTrue($categoryValidator->fails());
        $this->assertArrayHasKey('description', $categoryValidator->errors()->toArray());
    }

    public function test_task_accepts_valid_input_and_rejects_invalid_values(): void
    {
        $project = Project::factory()->create();
        $category = Category::factory()->for($project->user)->create();

        $validValidator = Validator::make([
            'project_id' => $project->id,
            'title' => 'Implementar API',
            'status' => 'pendente',
            'priority' => 'alta',
            'due_date' => '2027-01-10 12:00:00',
            'category_ids' => [$category->id],
        ], (new StoreTaskRequest)->rules());
        $invalidValidator = Validator::make([
            'project_id' => $project->id,
            'title' => 'Implementar API',
            'status' => 'cancelada',
            'priority' => 'urgente',
            'due_date' => 'data inválida',
            'category_ids' => [$category->id, $category->id],
        ], (new StoreTaskRequest)->rules());

        $this->assertFalse($validValidator->fails());
        $this->assertTrue($invalidValidator->fails());
        $this->assertArrayHasKey('status', $invalidValidator->errors()->toArray());
        $this->assertArrayHasKey('priority', $invalidValidator->errors()->toArray());
        $this->assertArrayHasKey('due_date', $invalidValidator->errors()->toArray());
        $this->assertArrayHasKey('category_ids.1', $invalidValidator->errors()->toArray());
    }

    public function test_project_update_accepts_partial_input(): void
    {
        $validator = Validator::make([
            'title' => 'Novo título',
        ], (new UpdateProjectRequest)->rules());

        $this->assertFalse($validator->fails());
    }
}
