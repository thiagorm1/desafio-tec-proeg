<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return Task::query()->with('categories')->paginate();
    }

    public function store(Request $request)
    { /* Implementar validação e criação. */
    }

    public function show(Task $task)
    {
        return $task->load(['project', 'categories']);
    }

    public function update(Request $request, Task $task)
    { /* Implementar validação e atualização. */
    }

    public function destroy(Task $task)
    { /* Implementar exclusão. */
    }
}
