# Portal Acadêmico PROEG

Aplicação para organizar projetos, tarefas e categorias. O repositório contém uma API Laravel e um portal Angular. Cada usuário acessa apenas seus próprios dados por meio de tokens Sanctum.

## Componentes

| Componente | Tecnologia | Endereço |
| --- | --- | --- |
| API | PHP 8.5, Laravel 13 e Sanctum | http://localhost:8000 |
| Documentação visual | Blade | http://localhost:8000/api/documentation |
| OpenAPI | JSON | http://localhost:8000/api/documentation/openapi |
| Portal | Angular 22 | http://localhost:4200 |

## Recursos

- Login, cadastro, logout e perfil autenticado.
- CRUD de projetos, tarefas e categorias.
- Quadro Kanban e lista filtrável de tarefas.
- Página inicial com prazos próximos e avanço dos projetos.
- Responsáveis opcionais por tarefa, exibidos como avatares de iniciais.
- Isolamento de dados por usuário com policies.

## Execução com Docker

Pré-requisitos: Docker Desktop e Docker Compose.

~~~powershell
Copy-Item .env.example .env
docker compose run --rm --no-deps -v "${PWD}:/var/www/html" app php artisan key:generate
docker compose up -d --build
docker compose exec app php artisan migrate --force
~~~

O Compose usa MySQL e publica a API em http://localhost:8000 e o portal estático em http://localhost:4200.

Para desenvolver o portal com recarregamento automático, mantenha a API ativa e execute:

~~~powershell
cd frontend
npm install
npm start
~~~

O Angular encaminha chamadas iniciadas por /api para a API em http://localhost:8000.

## Execução sem Docker

Pré-requisitos: PHP 8.5+, Composer, Node.js 22+ e npm.

~~~powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve
~~~

O banco local padrão é SQLite, em database/database.sqlite. O Docker usa MySQL, portanto os dois ambientes possuem dados independentes. Ao trocar de ambiente, crie uma conta ou faça login novamente.

## Uso do portal

1. Acesse http://localhost:4200 e crie uma conta.
2. Crie um projeto na aba Projetos.
3. Crie categorias, se necessário.
4. No Quadro de tarefas, informe título, projeto, prazo, categorias e responsáveis.
5. Os responsáveis aparecem como avatares de iniciais no cartão da tarefa.

Quando a API responde 401, o portal remove o token expirado e volta para a tela de login.

## API

Rotas públicas:

| Método | Rota | Descrição |
| --- | --- | --- |
| POST | /api/register | Cria uma conta e retorna token |
| POST | /api/login | Autentica e retorna token |

Rotas autenticadas:

| Método | Rota | Descrição |
| --- | --- | --- |
| POST | /api/logout | Revoga os tokens do usuário |
| GET | /api/me | Retorna o perfil |
| GET, POST | /api/projects | Lista ou cria projetos |
| GET, PATCH, DELETE | /api/projects/{id} | Consulta, altera ou exclui projetos |
| GET, POST | /api/tasks | Lista ou cria tarefas |
| GET, PATCH, DELETE | /api/tasks/{id} | Consulta, altera ou exclui tarefas |
| GET, POST | /api/categories | Lista ou cria categorias |
| GET, PATCH, DELETE | /api/categories/{id} | Consulta, altera ou exclui categorias |

Envie o token em todas as rotas privadas:

~~~http
Authorization: Bearer SEU_TOKEN
Accept: application/json
~~~

Filtros de tarefas:

~~~text
GET /api/tasks?project_id=1&status=pendente&priority=alta&due_date=2026-12-20
~~~

Os valores de status são pendente, em_andamento e concluida. As prioridades são baixa, media e alta.

### Responsáveis

O campo opcional assignees aceita até dez objetos com nome, e é devolvido em cada tarefa:

~~~json
{
  "assignees": [
    { "name": "Ana Silva" },
    { "name": "Bruno Costa" }
  ]
}
~~~

Ao atualizar uma tarefa com assignees, a lista de responsáveis existente é substituída pela lista enviada.

### Decisões de schema

- categories possui user_id para manter as categorias privadas ao usuário que as criou.
- task_assignees guarda os nomes dos responsáveis; não existe busca ou exposição de contas de outros usuários.
- due_date é obrigatório para que o quadro e a página inicial possam ordenar os prazos.
- Uma tarefa pode ter várias categorias pela tabela category_task.

## Testes

API:

~~~powershell
php artisan test
./vendor/bin/pint --format agent
~~~

Frontend:

~~~powershell
cd frontend
npm run build
npx ng test --watch=false
~~~

## Materiais adicionais

- [Collection Postman](docs/postman/desafio-tec-proeg.postman_collection.json)
- Documentação visual em http://localhost:8000/api/documentation
