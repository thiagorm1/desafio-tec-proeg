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
                'schemas' => [
                    'ProjectInput' => [
                        'type' => 'object',
                        'required' => ['title'],
                        'properties' => [
                            'title' => ['type' => 'string', 'maxLength' => 255],
                            'description' => ['type' => 'string', 'nullable' => true],
                        ],
                    ],
                    'CategoryInput' => [
                        'type' => 'object',
                        'required' => ['description'],
                        'properties' => ['description' => ['type' => 'string', 'maxLength' => 255]],
                    ],
                    'TaskInput' => [
                        'type' => 'object',
                        'required' => ['project_id', 'title', 'status', 'priority', 'due_date'],
                        'properties' => [
                            'project_id' => ['type' => 'integer'],
                            'title' => ['type' => 'string', 'maxLength' => 255],
                            'description' => ['type' => 'string', 'nullable' => true],
                            'status' => ['type' => 'string', 'enum' => ['pendente', 'em_andamento', 'concluida']],
                            'priority' => ['type' => 'string', 'enum' => ['baixa', 'media', 'alta']],
                            'due_date' => ['type' => 'string', 'format' => 'date-time'],
                            'category_ids' => ['type' => 'array', 'items' => ['type' => 'integer']],
                            'assignees' => ['type' => 'array', 'maxItems' => 10, 'items' => ['type' => 'object', 'required' => ['name'], 'properties' => ['name' => ['type' => 'string', 'maxLength' => 80]]]],
                        ],
                    ],
                    'RegisterInput' => [
                        'type' => 'object',
                        'required' => ['name', 'email', 'password', 'password_confirmation'],
                        'properties' => [
                            'name' => ['type' => 'string', 'maxLength' => 255],
                            'email' => ['type' => 'string', 'format' => 'email'],
                            'password' => ['type' => 'string', 'format' => 'password', 'minLength' => 8],
                            'password_confirmation' => ['type' => 'string', 'format' => 'password'],
                        ],
                    ],
                    'LoginInput' => [
                        'type' => 'object',
                        'required' => ['email', 'password'],
                        'properties' => [
                            'email' => ['type' => 'string', 'format' => 'email'],
                            'password' => ['type' => 'string', 'format' => 'password'],
                        ],
                    ],
                ],
            ],
            'paths' => [
                '/register' => [
                    'post' => ['summary' => 'Cria um usuário e retorna token', 'requestBody' => $this->requestBody('RegisterInput'), 'responses' => ['201' => ['description' => 'Usuário criado.'], '422' => ['description' => 'Dados inválidos.']]],
                ],
                '/login' => [
                    'post' => ['summary' => 'Autentica e retorna token', 'requestBody' => $this->requestBody('LoginInput'), 'responses' => ['200' => ['description' => 'Autenticado.'], '401' => ['description' => 'Credenciais inválidas.'], '422' => ['description' => 'Dados inválidos.']]],
                ],
                '/me' => [
                    'get' => ['summary' => 'Retorna o usuário autenticado', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Perfil retornado.'], '401' => ['description' => 'Não autenticado.']]],
                ],
                '/projects' => $this->collectionPaths('Projeto', 'ProjectInput'),
                '/projects/{project}' => $this->itemPaths('Projeto', 'ProjectInput', 'project'),
                '/tasks' => $this->collectionPaths('Tarefa', 'TaskInput', true),
                '/tasks/{task}' => $this->itemPaths('Tarefa', 'TaskInput', 'task'),
                '/categories' => $this->collectionPaths('Categoria', 'CategoryInput'),
                '/categories/{category}' => $this->itemPaths('Categoria', 'CategoryInput', 'category'),
            ],
        ]);
    }

    private function collectionPaths(string $resource, string $schema, bool $hasFilters = false): array
    {
        return [
            'get' => [
                'summary' => "Lista {$resource}s",
                'security' => [['bearerAuth' => []]],
                'parameters' => $hasFilters ? $this->taskFilters() : [],
                'responses' => $this->responses('200'),
            ],
            'post' => [
                'summary' => "Cria {$resource}",
                'security' => [['bearerAuth' => []]],
                'requestBody' => $this->requestBody($schema),
                'responses' => $this->responses('201'),
            ],
        ];
    }

    private function itemPaths(string $resource, string $schema, string $parameter): array
    {
        return [
            'parameters' => [['name' => $parameter, 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
            'get' => ['summary' => "Consulta {$resource}", 'security' => [['bearerAuth' => []]], 'responses' => $this->responses('200')],
            'patch' => ['summary' => "Atualiza {$resource}", 'security' => [['bearerAuth' => []]], 'requestBody' => $this->requestBody($schema), 'responses' => $this->responses('200')],
            'delete' => ['summary' => "Exclui {$resource}", 'security' => [['bearerAuth' => []]], 'responses' => $this->responses('204')],
        ];
    }

    private function requestBody(string $schema): array
    {
        return ['required' => true, 'content' => ['application/json' => ['schema' => ['$ref' => "#/components/schemas/{$schema}"]]]];
    }

    private function responses(string $success): array
    {
        return [
            $success => ['description' => 'Operação concluída com sucesso.'],
            '401' => ['description' => 'Não autenticado.'],
            '403' => ['description' => 'Sem permissão para este recurso.'],
            '404' => ['description' => 'Recurso não encontrado.'],
            '422' => ['description' => 'Dados inválidos.'],
        ];
    }

    private function taskFilters(): array
    {
        return [
            ['name' => 'project_id', 'in' => 'query', 'schema' => ['type' => 'integer']],
            ['name' => 'status', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['pendente', 'em_andamento', 'concluida']]],
            ['name' => 'priority', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['baixa', 'media', 'alta']]],
            ['name' => 'due_date', 'in' => 'query', 'schema' => ['type' => 'string', 'format' => 'date']],
            ['name' => 'page', 'in' => 'query', 'schema' => ['type' => 'integer', 'minimum' => 1]],
        ];
    }
}
