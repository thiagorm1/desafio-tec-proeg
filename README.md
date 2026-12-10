# API de Gerenciamento de Projetos e Tarefas

API REST desenvolvida em PHP/Laravel para o desafio técnico da UFPA. O sistema permitirá que usuários gerenciem seus projetos, tarefas e categorias.

## Tecnologias

- PHP 8.2+
- Laravel 13
- SQLite no desenvolvimento inicial
- MySQL configurável por ambiente

## Estrutura

```text
app/
  Http/Controllers/Api/  # Endpoints REST
  Models/                # Modelos Eloquent
database/migrations/     # Estrutura do banco de dados
routes/api.php           # Rotas da API
```

## Requisitos

- PHP 8.2 ou superior
- Composer 2
- Opcional: Docker Desktop

## Instalação local

```bash
git clone <url-do-repositorio>
cd api
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

A API estará disponível em `http://localhost:8000`.

## Execução com Docker

Enquanto o `docker-compose.yml` não é incluído (etapa posterior do projeto), é possível executar os comandos Laravel por meio da imagem oficial do Composer:

```bash
docker run --rm -v "${PWD}:/app" -w /app composer:2 php artisan migrate
docker run --rm -p 8000:8000 -v "${PWD}:/app" -w /app composer:2 php artisan serve --host=0.0.0.0 --port=8000
```

No PowerShell, execute os comandos dentro desta pasta.

## Banco de dados

O padrão é SQLite, usando `database/database.sqlite`. Para MySQL, altere o `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desafio_tecnico
DB_USERNAME=root
DB_PASSWORD=
```

Depois, crie o banco e execute `php artisan migrate`.

## Rotas atuais

- `GET /api/projects`
- `GET /api/tasks`
- `GET /api/categories`
- `GET /api/documentation`
- `GET /api/documentation/openapi`

Os endpoints CRUD, autenticação, validações, testes e Docker Compose serão concluídos nas próximas etapas do plano.

## Testes

```bash
php artisan test
```

## Segurança

O arquivo `.env` é ignorado pelo Git. Use `.env.example` como modelo de configuração e nunca publique credenciais reais.
