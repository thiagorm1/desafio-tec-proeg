<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::query()->paginate();
    }

    public function store(Request $request)
    { /* Implementar validação e criação. */
    }

    public function show(Project $project)
    {
        return $project->load('tasks');
    }

    public function update(Request $request, Project $project)
    { /* Implementar validação e atualização. */
    }

    public function destroy(Project $project)
    { /* Implementar exclusão. */
    }
}
