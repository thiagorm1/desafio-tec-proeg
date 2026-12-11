<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Documentação do Portal Acadêmico PROEG">
    <title>Documentação — Portal Acadêmico PROEG</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f7f9fc; }
        * { box-sizing: border-box; }
        body { margin: 0; line-height: 1.5; }
        a { color: #1d4ed8; }
        .page { max-width: 72rem; margin: 0 auto; padding: 2rem 1.25rem 4rem; }
        .hero { display: flex; align-items: start; justify-content: space-between; gap: 2rem; padding: 1.5rem 0 2rem; border-bottom: 1px solid #dbe3ec; }
        .brand { display: flex; align-items: center; gap: .65rem; color: inherit; text-decoration: none; }
        .brand-mark { display: grid; place-items: center; width: 2.25rem; height: 2.25rem; border-radius: .35rem; background: #1d4ed8; color: #fff; font-family: Georgia, serif; font-weight: 700; }
        .brand strong, .brand small { display: block; }
        .brand small, .eyebrow, .muted { color: #64748b; }
        .eyebrow { margin: 2.75rem 0 .35rem; font-size: .72rem; font-weight: 750; letter-spacing: .09em; text-transform: uppercase; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: .45rem; font-size: clamp(1.8rem, 4vw, 2.7rem); letter-spacing: -.05em; }
        h2 { margin-bottom: .8rem; font-size: 1.15rem; letter-spacing: -.025em; }
        h3 { margin-bottom: .35rem; font-size: .9rem; }
        .lead { max-width: 43rem; color: #475569; }
        .actions { display: flex; flex-wrap: wrap; gap: .6rem; }
        .button { display: inline-flex; align-items: center; justify-content: center; border: 1px solid #1d4ed8; border-radius: .35rem; padding: .6rem .8rem; background: #1d4ed8; color: #fff; font-size: .8rem; font-weight: 700; text-decoration: none; }
        .button.secondary { background: #fff; color: #1d4ed8; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .8rem; }
        .card { border: 1px solid #dbe3ec; border-radius: .45rem; background: #fff; padding: 1rem; }
        .card p { margin-bottom: 0; color: #64748b; font-size: .82rem; }
        .section { margin-top: 2.5rem; }
        .table-wrap { overflow-x: auto; border: 1px solid #dbe3ec; border-radius: .45rem; background: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; }
        th, td { padding: .72rem .85rem; border-bottom: 1px solid #e7edf5; text-align: left; white-space: nowrap; }
        th { background: #f8fafc; color: #475569; font-size: .68rem; letter-spacing: .06em; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        code, pre { font-family: "SFMono-Regular", Consolas, monospace; }
        code { border-radius: .2rem; background: #eff6ff; padding: .12rem .25rem; color: #1e40af; font-size: .82em; }
        pre { margin: 0; overflow-x: auto; border: 1px solid #dbe3ec; border-radius: .45rem; background: #0f172a; padding: 1rem; color: #e2e8f0; font-size: .78rem; line-height: 1.65; }
        .notice { border-left: 3px solid #1d4ed8; background: #eff6ff; padding: .8rem .95rem; color: #1e3a8a; font-size: .82rem; }
        .footer { margin-top: 3rem; border-top: 1px solid #dbe3ec; padding-top: 1rem; color: #64748b; font-size: .75rem; }
        @media (max-width: 700px) { .page { padding: 1.25rem 1rem 3rem; } .hero { flex-direction: column; gap: 1rem; } .grid { grid-template-columns: 1fr; } .actions { width: 100%; } .button { flex: 1; } }
    </style>
</head>
<body>
    <main class="page">
        <header class="hero">
            <div>
                <a class="brand" href="{{ $portalUrl }}">
                    <span class="brand-mark">P</span>
                    <span><strong>PROEG</strong><small>Portal Acadêmico</small></span>
                </a>
                <p class="eyebrow">Documentação do projeto</p>
                <h1>Projetos e tarefas em um só portal.</h1>
                <p class="lead">Guia de execução, autenticação e uso da API do Portal Acadêmico PROEG.</p>
            </div>
            <div class="actions">
                <a class="button secondary" href="{{ $portalUrl }}">Abrir portal</a>
                <a class="button" href="{{ $openApiUrl }}">Ver OpenAPI</a>
            </div>
        </header>

        <section class="section">
            <p class="eyebrow">Visão geral</p>
            <div class="grid">
                <article class="card"><h2>API Laravel</h2><p>Projetos, tarefas, categorias, responsáveis e tokens Sanctum.</p></article>
                <article class="card"><h2>Portal Angular</h2><p>Início, Kanban, lista, projetos, categorias e perfil autenticado.</p></article>
                <article class="card"><h2>Dados isolados</h2><p>Policies restringem cada recurso ao usuário proprietário.</p></article>
            </div>
        </section>

        <section class="section">
            <p class="eyebrow">Execução local</p>
            <h2>Com Docker</h2>
            <pre>Copy-Item .env.example .env
docker compose up -d --build
docker compose exec app php artisan migrate --force</pre>
            <p class="muted">A API fica em <code>http://localhost:8000</code> e o banco é MySQL. Para executar o portal, entre em <code>frontend</code>, execute <code>npm install</code> e <code>npm start</code>.</p>
        </section>

        <section class="section">
            <p class="eyebrow">Autenticação</p>
            <h2>Use o token nas rotas privadas</h2>
            <pre>Authorization: Bearer SEU_TOKEN
Accept: application/json</pre>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Método</th><th>Rota</th><th>Descrição</th></tr></thead>
                    <tbody>
                        <tr><td>POST</td><td><code>/api/register</code></td><td>Cria conta e retorna token</td></tr>
                        <tr><td>POST</td><td><code>/api/login</code></td><td>Autentica e retorna token</td></tr>
                        <tr><td>POST</td><td><code>/api/logout</code></td><td>Revoga tokens do usuário</td></tr>
                        <tr><td>GET</td><td><code>/api/me</code></td><td>Retorna o perfil autenticado</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="section">
            <p class="eyebrow">Recursos privados</p>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Recurso</th><th>Rotas</th><th>Uso</th></tr></thead>
                    <tbody>
                        <tr><td>Projetos</td><td><code>GET, POST /api/projects</code><br><code>GET, PATCH, DELETE /api/projects/{id}</code></td><td>Organiza as frentes de trabalho.</td></tr>
                        <tr><td>Tarefas</td><td><code>GET, POST /api/tasks</code><br><code>GET, PATCH, DELETE /api/tasks/{id}</code></td><td>Controla status, prioridade, prazo, categorias e responsáveis.</td></tr>
                        <tr><td>Categorias</td><td><code>GET, POST /api/categories</code><br><code>GET, PATCH, DELETE /api/categories/{id}</code></td><td>Classifica tarefas com etiquetas reutilizáveis.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="section">
            <p class="eyebrow">Tarefas e responsáveis</p>
            <h2>Exemplo de criação</h2>
            <pre>{
  "project_id": 1,
  "title": "Revisar documentação",
  "status": "pendente",
  "priority": "media",
  "due_date": "2026-12-20",
  "category_ids": [1],
  "assignees": [{"name": "Ana Silva"}]
}</pre>
            <p class="notice">O campo <code>assignees</code> é opcional, aceita até dez nomes e é retornado na tarefa. Os avatares exibidos no quadro são formados pelas iniciais de cada responsável.</p>
        </section>

        <section class="section">
            <p class="eyebrow">Portal web</p>
            <div class="grid">
                <article class="card"><h3>Início</h3><p>Resumo de status, prazos próximos e avanço dos projetos.</p></article>
                <article class="card"><h3>Quadro e lista</h3><p>Kanban e filtros por projeto, status, prioridade e prazo.</p></article>
                <article class="card"><h3>Gestão</h3><p>Criação de projetos, categorias, tarefas e responsáveis.</p></article>
            </div>
        </section>

        <footer class="footer">Portal Acadêmico PROEG · API Laravel e frontend Angular</footer>
    </main>
</body>
</html>
