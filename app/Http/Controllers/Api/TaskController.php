<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'project_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['pendente', 'em_andamento', 'concluida'])],
            'priority' => ['nullable', Rule::in(['baixa', 'media', 'alta'])],
            'due_date' => ['nullable', 'date'],
        ]);

        $tasks = Task::query()
            ->whereHas('project', function (Builder $query) use ($request): void {
                $query->whereBelongsTo($request->user());
            })
            ->with(['categories', 'assignees'])
            ->when($filters['project_id'] ?? null, function (Builder $query, int $projectId): void {
                $query->where('project_id', $projectId);
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($filters['priority'] ?? null, function (Builder $query, string $priority): void {
                $query->where('priority', $priority);
            })
            ->when($filters['due_date'] ?? null, function (Builder $query, string $dueDate): void {
                $query->whereDate('due_date', $dueDate);
            })
            ->orderBy('due_date')
            ->orderByDesc('id')
            ->paginate();

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $data = $request->validated();
        $project = Project::query()->findOrFail($data['project_id']);
        $categoryIds = $data['category_ids'] ?? [];
        $assignees = $data['assignees'] ?? [];

        $this->authorize('view', $project);
        $this->ensureCategoriesBelongToUser($categoryIds, $request);

        $task = $project->tasks()->create(Arr::except($data, ['project_id', 'category_ids', 'assignees']));
        $task->categories()->sync($categoryIds);
        $task->assignees()->createMany($assignees);

        return (new TaskResource($task->load(['project', 'categories', 'assignees'])))->response()->setStatusCode(201);
    }

    public function show(Task $task): TaskResource
    {
        $this->authorize('view', $task);

        return new TaskResource($task->load(['project', 'categories', 'assignees']));
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $this->authorize('update', $task);

        $data = $request->validated();
        $categoryIds = Arr::pull($data, 'category_ids');
        $assignees = Arr::pull($data, 'assignees');

        if (array_key_exists('project_id', $data)) {
            $project = Project::query()->findOrFail($data['project_id']);
            $this->authorize('view', $project);
        }

        if ($categoryIds !== null) {
            $this->ensureCategoriesBelongToUser($categoryIds, $request);
        }

        $task->update($data);

        if ($categoryIds !== null) {
            $task->categories()->sync($categoryIds);
        }

        if ($assignees !== null) {
            $task->assignees()->delete();
            $task->assignees()->createMany($assignees);
        }

        return new TaskResource($task->fresh()->load(['project', 'categories', 'assignees']));
    }

    public function destroy(Task $task): Response
    {
        $this->authorize('delete', $task);

        $task->delete();

        return response()->noContent();
    }

    /**
     * @param  array<int>  $categoryIds
     */
    private function ensureCategoriesBelongToUser(array $categoryIds, Request $request): void
    {
        if ($categoryIds === []) {
            return;
        }

        $ownedCategoryCount = Category::query()
            ->whereBelongsTo($request->user())
            ->whereKey($categoryIds)
            ->count();

        if ($ownedCategoryCount !== count($categoryIds)) {
            throw new AuthorizationException;
        }
    }
}
