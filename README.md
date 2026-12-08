# Controle de Estoque

Trabalho final da disciplina de Programação para Web II — UNAERP.

| | |
|---|---|
| **Integrantes / RA** | Welton Dolce — 842698<br>Gabriel Ednil — 841365<br>Fabio Trindade — 842652 |
| **Disciplina** | Programação para Web II |
| **Aplicação publicada** | https://faculdade-web2-final.vercel.app |
| **Repositório** | https://github.com/Weltinkk/faculdade-web2-final |

## Visão geral

Pequenos comércios costumam controlar o estoque em planilha ou caderno e só percebem que um produto acabou quando o cliente pede. A ideia do sistema é resolver isso de forma simples: cada usuário cadastra suas categorias e produtos com um estoque mínimo, registra as entradas e saídas de mercadoria, e o sistema mantém o saldo e o histórico de cada produto, destacando os que precisam de reposição.

Este projeto é a evolução do trabalho da parcial (uma API REST em Java/Spring Boot com categorias, produtos e movimentações). As regras de negócio da parcial foram mantidas, e foram adicionados login de usuários, telas, banco em nuvem e deploy.

**Público-alvo:** pequenos comerciantes, almoxarifados e quem precisa de um controle de estoque básico sem instalar nada.

### Requisitos funcionais

| Código | Descrição |
|---|---|
| RF01 | O usuário deve poder criar uma conta e fazer login com e-mail e senha. |
| RF02 | O usuário deve poder cadastrar, listar, editar e excluir categorias. |
| RF03 | O usuário deve poder cadastrar, listar, editar e excluir produtos, sempre vinculados a uma categoria. |
| RF04 | A listagem de produtos deve permitir filtrar por categoria e mostrar só os produtos abaixo do estoque mínimo. |
| RF05 | Produtos com quantidade abaixo do estoque mínimo devem aparecer destacados. |
| RF06 | Cada usuário só pode ver e alterar os próprios dados. |
| RF07 | Não deve ser possível excluir uma categoria que ainda tenha produtos. |
| RF08 | O usuário deve poder registrar entradas e saídas de estoque, com quantidade e observação. |
| RF09 | A quantidade do produto só muda por movimentações; cada movimentação guarda o saldo após a operação. |
| RF10 | Uma saída maior que o saldo disponível deve ser recusada (o estoque nunca fica negativo). |
| RF11 | O usuário deve poder consultar o histórico de movimentações, geral ou por produto. |
| RF12 | Não deve ser possível excluir um produto que já tenha movimentações. |

### Requisitos não funcionais

| Código | Descrição |
|---|---|
| RNF01 | Senhas armazenadas com `password_hash` (bcrypt), nunca em texto puro. |
| RNF02 | Todas as consultas usam prepared statements do PDO (proteção contra SQL Injection). |
| RNF03 | Todo dado exibido na tela passa por `htmlspecialchars` (proteção contra XSS). |
| RNF04 | Formulários que alteram dados exigem token CSRF. |
| RNF05 | Validação dos dados no front-end (HTML5 e JavaScript) e no back-end (PHP). |
| RNF06 | Aplicação acessível somente via HTTPS (a Vercel redireciona HTTP para HTTPS automaticamente). |
| RNF07 | Credenciais do banco ficam em variáveis de ambiente, fora do repositório. |
| RNF08 | Tabelas e colunas do banco em snake_case. |
| RNF09 | Movimentações gravadas em transação, com bloqueio da linha do produto (`SELECT ... FOR UPDATE`), para duas saídas simultâneas não deixarem o saldo errado. |

## Arquitetura

O back-end é em PHP 8.4 seguindo o padrão MVC, sem framework. O banco é PostgreSQL hospedado no Supabase. A aplicação roda na Vercel dentro de um container Docker com [FrankenPHP](https://frankenphp.dev) (PHP + servidor Caddy), seguindo o [guia oficial da Vercel para PHP](https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker).

![Diagrama de arquitetura](docs/diagramas/arquitetura.svg)

Fluxo de uma requisição: a Vercel cuida do HTTPS e repassa a requisição para o container. O Caddy entrega direto os arquivos que existem em `public/` (CSS e JS) e manda todas as outras URLs para o `public/index.php`, onde ficam as rotas. O `Router` encontra a rota, confere se o usuário está logado e o token CSRF, e chama o método do controller. O controller valida os dados, usa os models para acessar o banco e renderiza a view.

### Estrutura de pastas

```
estoque-php/
├── app/
│   ├── Core/          classes base: Router, Controller, Auth, Database, SessaoBanco, Env e funções auxiliares
│   ├── Controllers/   AuthController, CategoriaController, ProdutoController, MovimentacaoController
│   ├── Models/        Usuario, Categoria, Produto, Movimentacao (regras de negócio e consultas SQL)
│   └── Views/         telas em PHP/HTML, separadas por módulo
├── public/            única pasta acessível pelo navegador
│   ├── index.php      ponto de entrada e definição das rotas
│   └── assets/        style.css e app.js
├── docs/
│   ├── schema.sql     script de criação do banco
│   ├── diagramas/     diagrama de arquitetura e DER
│   └── evidencias/    capturas de tela da aplicação publicada
├── Dockerfile         imagem usada pela Vercel (FrankenPHP + extensão pdo_pgsql)
├── Caddyfile          configuração do servidor web dentro do container
└── .env.example
```

## Banco de dados

### DER

![DER](docs/diagramas/der.svg)

A tabela `sessoes` não tem relacionamento: ela guarda as sessões de login, porque na Vercel cada requisição pode rodar em uma instância diferente e a sessão em arquivo se perderia.

### Dicionário de dados

**usuarios**

| Coluna | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | SERIAL | PK | Identificador do usuário |
| nome | VARCHAR(100) | NOT NULL | Nome do usuário |
| email | VARCHAR(150) | NOT NULL, UNIQUE | E-mail usado no login |
| senha_hash | VARCHAR(255) | NOT NULL | Hash da senha |
| criado_em | TIMESTAMP | NOT NULL, padrão NOW() | Data do cadastro |

**categorias**

| Coluna | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | SERIAL | PK | Identificador da categoria |
| nome | VARCHAR(80) | NOT NULL, UNIQUE junto com usuario_id | Nome da categoria |
| descricao | VARCHAR(255) | — | Descrição opcional |
| usuario_id | INTEGER | NOT NULL, FK → usuarios.id (ON DELETE CASCADE) | Dono da categoria |
| criado_em | TIMESTAMP | NOT NULL, padrão NOW() | Data do cadastro |

**produtos**

| Coluna | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | SERIAL | PK | Identificador do produto |
| sku | VARCHAR(40) | NOT NULL, UNIQUE junto com usuario_id | Código do produto |
| nome | VARCHAR(120) | NOT NULL | Nome do produto |
| quantidade_atual | INTEGER | NOT NULL, padrão 0, CHECK >= 0 | Quantidade em estoque |
| estoque_minimo | INTEGER | NOT NULL, padrão 0, CHECK >= 0 | Quantidade mínima desejada |
| categoria_id | INTEGER | NOT NULL, FK → categorias.id (ON DELETE RESTRICT) | Categoria do produto |
| usuario_id | INTEGER | NOT NULL, FK → usuarios.id (ON DELETE CASCADE) | Dono do produto |
| criado_em | TIMESTAMP | NOT NULL, padrão NOW() | Data do cadastro |

**movimentacoes**

| Coluna | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | SERIAL | PK | Identificador da movimentação |
| produto_id | INTEGER | NOT NULL, FK → produtos.id | Produto movimentado |
| usuario_id | INTEGER | NOT NULL, FK → usuarios.id (ON DELETE CASCADE) | Dono da movimentação |
| tipo | VARCHAR(10) | NOT NULL, CHECK IN ('ENTRADA', 'SAIDA') | Tipo da movimentação |
| quantidade | INTEGER | NOT NULL, CHECK > 0 | Quantidade movimentada |
| saldo_apos | INTEGER | NOT NULL, CHECK >= 0 | Quantidade do produto depois da movimentação |
| observacao | VARCHAR(255) | — | Observação opcional (ex.: "compra do fornecedor") |
| data_hora | TIMESTAMPTZ | NOT NULL, padrão NOW() | Data e hora da movimentação |

**sessoes**

| Coluna | Tipo | Restrições | Descrição |
|---|---|---|---|
| id | VARCHAR(128) | PK | Id da sessão (o mesmo do cookie) |
| dados | TEXT | NOT NULL | Dados da sessão serializados pelo PHP |
| atualizado_em | TIMESTAMP | NOT NULL, padrão NOW() | Último acesso, usado para limpar sessões antigas |

## Rotas

Movimentações não têm rotas de editar nem excluir: elas formam o histórico do estoque, e mudar uma movimentação antiga deixaria o `saldo_apos` das seguintes errado.

Como formulário HTML só envia GET e POST, as rotas PUT e DELETE são enviadas como POST com um campo oculto `_method`. Toda requisição que não é GET também precisa do campo `_csrf`; sem ele a resposta é 403.

| Método | Rota | Login | Parâmetros | Resposta |
|---|---|---|---|---|
| GET | `/` | Não | — | Redireciona para `/produtos` (logado) ou `/login` |
| GET | `/login` | Não | — | Formulário de login |
| POST | `/login` | Não | email, senha | Redireciona para `/produtos` ou mostra erro |
| GET | `/registro` | Não | — | Formulário de cadastro |
| POST | `/registro` | Não | nome, email, senha, senha_confirmacao | Cria a conta e redireciona para `/produtos`, ou mostra os erros |
| POST | `/logout` | Sim | — | Encerra a sessão e redireciona para `/login` |
| GET | `/categorias` | Sim | — | Lista de categorias |
| GET | `/categorias/novo` | Sim | — | Formulário de cadastro |
| POST | `/categorias` | Sim | nome, descricao | Redireciona para `/categorias` ou mostra os erros |
| GET | `/categorias/{id}/editar` | Sim | id (na URL) | Formulário de edição ou 404 |
| PUT | `/categorias/{id}` | Sim | id (na URL), nome, descricao | Redireciona para `/categorias`, mostra os erros ou 404 |
| DELETE | `/categorias/{id}` | Sim | id (na URL) | Redireciona para `/categorias` (com erro se houver produtos) ou 404 |
| GET | `/produtos` | Sim | categoria_id e abaixo_minimo (opcionais, na query) | Lista de produtos |
| GET | `/produtos/novo` | Sim | — | Formulário de cadastro |
| POST | `/produtos` | Sim | sku, nome, categoria_id, estoque_minimo, quantidade_inicial (opcional) | Redireciona para `/produtos` ou mostra os erros. Se houver quantidade inicial, registra uma entrada |
| GET | `/produtos/{id}/editar` | Sim | id (na URL) | Formulário de edição ou 404 |
| PUT | `/produtos/{id}` | Sim | id (na URL), sku, nome, categoria_id, estoque_minimo | Redireciona para `/produtos`, mostra os erros ou 404 |
| DELETE | `/produtos/{id}` | Sim | id (na URL) | Redireciona para `/produtos` (com erro se houver movimentações) ou 404 |
| GET | `/movimentacoes` | Sim | produto_id (opcional, na query) | Histórico de movimentações |
| GET | `/movimentacoes/nova` | Sim | produto_id (opcional, já deixa o produto selecionado) | Formulário de entrada/saída |
| POST | `/movimentacoes` | Sim | produto_id, tipo (ENTRADA ou SAIDA), quantidade, observacao | Redireciona para o histórico do produto, ou mostra os erros (inclusive estoque insuficiente) |
| GET | `/saude` | Não | — | Texto `ok` se o banco estiver respondendo |

## Deploy

### 1. Banco no Supabase
1. Crie um projeto em [supabase.com](https://supabase.com) e guarde a senha do banco.
2. Abra o **SQL Editor**, cole o conteúdo de `docs/schema.sql` e clique em **Run**.
3. Clique em **Connect** (no topo do projeto) e copie os dados do **Session pooler**: host, porta, banco e usuário.
   - O usuário do pooler tem o formato `postgres.<id-do-projeto>`.
   - Não use a conexão direta (`db.xxxx.supabase.co`): ela só funciona por IPv6, e a Vercel não tem suporte a IPv6.

### 2. Código no GitHub
Suba o projeto para um repositório. O `.env` está no `.gitignore` e não vai junto.

### 3. Aplicação na Vercel
1. Em [vercel.com](https://vercel.com), clique em **Add New → Project** e importe o repositório.
2. Em **Framework Preset**, confira se está **Container** (a Vercel usa o `Dockerfile` do projeto). Se ficar como **Other**, a Vercel publica os arquivos como site estático e o navegador baixa o `index.php` em vez de executar.
3. Em **Environment Variables**, cadastre as variáveis do `.env.example` com os dados do pooler:
   `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` e `DB_SSLMODE=require`.
4. Clique em **Deploy**. A Vercel monta a imagem a partir do `Dockerfile`.
5. Acesse `https://<seu-projeto>.vercel.app/saude`: se aparecer `ok`, a conexão com o banco está funcionando.

Se mudar alguma variável depois, é preciso fazer **Redeploy** para ela valer.

### Rodando localmente
É preciso ter PHP 8.3 ou mais novo com a extensão `pdo_pgsql`.

```bash
cp .env.example .env        # e preencha com os dados do banco
cd public
php -S localhost:8000 index.php
```

## Primeiro acesso

O sistema não vem com usuário pronto. Para usar:

1. Clique em **Cadastre-se** e crie sua conta.
2. Em **Categorias**, cadastre pelo menos uma categoria.
3. Em **Produtos**, cadastre um produto (pode informar uma quantidade inicial).
4. Use **Movimentar** na listagem de produtos, ou o menu **Movimentações**, para registrar entradas e saídas.

## Evidências de funcionamento

**Tela de login**

![Tela de login](docs/evidencias/01-login.png)

**Listagem de produtos** (com o destaque de estoque baixo, os filtros e as ações)

![Listagem de produtos](docs/evidencias/02-produtos.png)

**Cadastro de usuário**

![Cadastro de usuário](docs/evidencias/03-cadastro-usuario.png)

**Cadastro de produto** (a quantidade inicial é opcional e já gera a entrada no histórico)

![Cadastro de produto](docs/evidencias/04-novo-produto.png)

**Edição de produto** (a quantidade não é editável, só muda por movimentação)

![Edição de produto](docs/evidencias/05-editar-produto.png)

**Exclusão de produto** (confirmação antes de excluir)

![Exclusão de produto](docs/evidencias/06-excluir-produto.png)

**Listagem de categorias** (com a quantidade de produtos de cada uma)

![Listagem de categorias](docs/evidencias/07-categorias.png)

**Registro de movimentação** (o produto mostra o saldo atual)

![Nova movimentação](docs/evidencias/08-nova-movimentacao.png)

**Histórico de movimentações** (entrada e saída, com o saldo após cada uma)

![Histórico de movimentações](docs/evidencias/09-movimentacoes.png)
