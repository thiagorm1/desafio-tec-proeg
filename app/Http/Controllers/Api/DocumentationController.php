<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DocumentationController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'name' => 'API de Gerenciamento de Projetos e Tarefas',
            'version' => 'v1',
            'openapi_url' => url('/api/documentation/openapi'),
            'resources' => [
                'projects' => '/api/projects',
                'tasks' => '/api/tasks',
                'categories' => '/api/categories',
            ],
        ]);
    }

    public function openApi(): JsonResponse
    {
        return response()->json([
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'API de Gerenciamento de Projetos e Tarefas',
                'version' => '1.0.0',
                'description' => 'Documentação inicial dos recursos da API.',
            ],
            'servers' => [['url' => url('/api')]],
            'paths' => [
                '/projects' => $this->resourcePaths('Projeto'),
                '/tasks' => $this->resourcePaths('Tarefa'),
                '/categories' => $this->resourcePaths('Categoria'),
            ],
        ]);
    }

    private function resourcePaths(string $resource): array
    {
        return [
            'get' => ['summary' => "Lista {$resource}s", 'responses' => ['200' => ['description' => 'Lista retornada com sucesso.']]],
            'post' => ['summary' => "Cria {$resource}", 'responses' => ['201' => ['description' => 'Recurso criado com sucesso.'], '422' => ['description' => 'Dados inválidos.']]],
        ];
    }
}
