<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function index(): View
    {
        return view('documentation', [
            'openApiUrl' => url('/api/documentation/openapi'),
            'portalUrl' => 'http://localhost:4200',
        ]);
    }

    public function openApi(): JsonResponse
    {
        return response()->json([
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'API de Gerenciamento de Projetos e Tarefas',
                'version' => '1.0.0',
                'description' => 'Documentação dos recursos de projetos, tarefas, categorias e responsáveis.',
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
