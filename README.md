# API de Gerenciamento de Projetos e Tarefas

API REST em Laravel para o desafio técnico da PROEG/UFPA. Cada usuário possui seus próprios projetos, tarefas e categorias; tokens Sanctum protegem todos os recursos privados.

## Tecnologias

- PHP 8.5+
- Laravel 13
- Laravel Sanctum
- SQLite para desenvolvimento local
- Docker, Nginx e MySQL 8.4

## Recursos

- Cadastro, login, logout e perfil autenticado.
- CRUD de projetos, tarefas e categorias.
- Relação muitos-para-muitos entre tarefas e categorias.
- Filtros de tarefas por projeto, status, prioridade e prazo.
- Policies que isolam os dados de cada usuário.
- OpenAPI inicial e collection Postman.

## Instalação local

```bash
git clone https://github.com/thiagorm1/desafio-tec-proeg.git
cd desafio-tec-proeg
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

No PowerShell, substitua `cp` por `Copy-Item`. A API estará em `http://localhost:8000`.

O banco padrão é SQLite, em `database/database.sqlite`. Para usar MySQL localmente, ajuste no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desafio_tecnico
DB_USERNAME=root
DB_PASSWORD=
```

## Docker

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan migrate --force
```

A API ficará disponível em `http://localhost:8000`. O Compose fornece MySQL com banco `desafio_tecnico`, usuário `desafio` e senha `desafio_secret`. Para encerrar e remover os volumes:

```bash
docker compose down -v
```

## Autenticação

Registre um usuário ou faça login e envie o token em todas as rotas privadas:

```http
Authorization: Bearer <token>
```

| Método | Rota | Descrição |
| --- | --- | --- |
| POST | `/api/register` | Cria uma conta e retorna token |
| POST | `/api/login` | Autentica e retorna token |
| POST | `/api/logout` | Revoga os tokens do usuário |
| GET | `/api/me` | Retorna o perfil autenticado |
| GET, POST | `/api/projects` | Lista/cria projetos |
| GET, PATCH, DELETE | `/api/projects/{project}` | Consulta/altera/exclui projeto |
| GET, POST | `/api/tasks` | Lista/cria tarefas |
| GET, PATCH, DELETE | `/api/tasks/{task}` | Consulta/altera/exclui tarefa |
| GET, POST | `/api/categories` | Lista/cria categorias |
| GET, PATCH, DELETE | `/api/categories/{category}` | Consulta/altera/exclui categoria |

### Filtros de tarefas

Use parâmetros opcionais em `GET /api/tasks`:

```text
?project_id=1&status=pendente&priority=alta&due_date=2027-01-10
```

Valores aceitos:

- Status: `pendente`, `em_andamento`, `concluida`.
- Prioridade: `baixa`, `media`, `alta`.

## Documentação e Postman

- Resumo: `GET /api/documentation`
- OpenAPI JSON: `GET /api/documentation/openapi`
- Collection: [docs/postman/desafio-tec-proeg.postman_collection.json](docs/postman/desafio-tec-proeg.postman_collection.json)

Após importar a collection, execute **Cadastrar** ou **Login**; ela salva automaticamente o token na variável `token`.

## Testes e qualidade

```bash
php artisan test
./vendor/bin/pint --format agent
```

## Segurança

`.env` e o banco SQLite local não são versionados. Nunca publique credenciais reais. As rotas de login/cadastro possuem limitação de tentativas, e policies impedem acesso a dados de outros usuários.
