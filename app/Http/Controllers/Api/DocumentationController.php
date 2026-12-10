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
                'register' => '/api/register',
                'login' => '/api/login',
                'profile' => '/api/me',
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
            'components' => [
                'securitySchemes' => [
                    'bearerAuth' => [
                        'type' => 'http',
                        'scheme' => 'bearer',
                        'bearerFormat' => 'API token',
                    ],
                ],
            ],
            'paths' => [
                '/register' => [
                    'post' => ['summary' => 'Cria um usuário e retorna token', 'responses' => ['201' => ['description' => 'Usuário criado.'], '422' => ['description' => 'Dados inválidos.']]],
                ],
                '/login' => [
                    'post' => ['summary' => 'Autentica e retorna token', 'responses' => ['200' => ['description' => 'Autenticado.'], '401' => ['description' => 'Credenciais inválidas.']]],
                ],
                '/me' => [
                    'get' => ['summary' => 'Retorna o usuário autenticado', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Perfil retornado.'], '401' => ['description' => 'Não autenticado.']]],
                ],
                '/projects' => $this->resourcePaths('Projeto'),
                '/tasks' => $this->resourcePaths('Tarefa'),
                '/categories' => $this->resourcePaths('Categoria'),
            ],
        ]);
    }

    private function resourcePaths(string $resource): array
    {
        return [
            'get' => ['summary' => "Lista {$resource}s", 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Lista retornada com sucesso.'], '401' => ['description' => 'Não autenticado.']]],
            'post' => ['summary' => "Cria {$resource}", 'security' => [['bearerAuth' => []]], 'responses' => ['201' => ['description' => 'Recurso criado com sucesso.'], '401' => ['description' => 'Não autenticado.'], '422' => ['description' => 'Dados inválidos.']]],
        ];
    }
}
