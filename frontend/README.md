# Frontend do Portal Acadêmico PROEG

Portal Angular para a API de projetos e tarefas.

## Pré-requisitos

- Node.js 22+
- npm
- API Laravel em http://localhost:8000

## Instalação

~~~powershell
npm install
npm start
~~~

Abra http://localhost:4200. O arquivo proxy.conf.json encaminha /api para a API Laravel.

## Funcionalidades

- Login e cadastro com token Sanctum.
- Limpeza da sessão e retorno ao login após resposta 401.
- Página inicial com totais, prazos e avanço dos projetos.
- Quadro Kanban para tarefas pendentes, em andamento e concluídas.
- Lista de tarefas com filtros.
- Gestão de projetos, categorias e perfil.
- Responsáveis por tarefa e avatares por iniciais no quadro.
- Animação curta na troca de abas.

## Comandos

| Comando | Finalidade |
| --- | --- |
| npm start | Inicia o servidor de desenvolvimento |
| npm run build | Gera a versão de produção em dist/frontend |
| npx ng test --watch=false | Executa os testes uma vez |

## Estrutura

~~~text
src/app/
├── core/                 Cliente HTTP, modelos e autenticação
├── pages/auth/           Login e cadastro
└── pages/dashboard/      Início, Kanban, lista, projetos, categorias e perfil
~~~

## Responsáveis

No formulário de tarefa, escreva um nome em Responsáveis e clique em Adicionar. A API recebe os dados no campo assignees e o Kanban exibe os avatares formados pelas iniciais.
