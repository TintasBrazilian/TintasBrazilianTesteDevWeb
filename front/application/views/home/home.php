<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Documentação - Teste de Processo Seletivo</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        line-height: 1.6;
        color: #2c3e50;
        background: #f5f7fa;
        padding: 30px 20px;
    }
    .container {
        max-width: 900px;
        margin: 0 auto;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 40px;
    }
    h1 {
        color: #1a73e8;
        border-bottom: 3px solid #1a73e8;
        padding-bottom: 10px;
        margin-bottom: 25px;
    }
    h2 {
        color: #34495e;
        margin-top: 30px;
        margin-bottom: 15px;
        padding-left: 10px;
        border-left: 4px solid #1a73e8;
    }
    h3 {
        color: #2c3e50;
        margin-top: 20px;
        margin-bottom: 10px;
    }
    p { margin-bottom: 12px; }
    code {
        background: #f1f3f4;
        color: #c0392b;
        padding: 2px 6px;
        border-radius: 3px;
        font-family: "Courier New", Consolas, monospace;
        font-size: 0.92em;
    }
    pre {
        background: #2d2d2d;
        color: #f8f8f2;
        padding: 16px;
        border-radius: 6px;
        overflow-x: auto;
        margin: 12px 0;
        font-size: 0.9em;
    }
    pre code {
        background: transparent;
        color: inherit;
        padding: 0;
    }
    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 0.8em;
        font-weight: bold;
        margin-right: 8px;
    }
    .badge-post { background: #27ae60; color: #fff; }
    .badge-get { background: #2980b9; color: #fff; }
    .route {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
        margin: 12px 0;
        font-family: "Courier New", monospace;
    }
    .info-box {
        background: #e8f4fd;
        border-left: 4px solid #1a73e8;
        padding: 12px 16px;
        margin: 15px 0;
        border-radius: 4px;
    }
    .warn-box {
        background: #fff8e1;
        border-left: 4px solid #f39c12;
        padding: 12px 16px;
        margin: 15px 0;
        border-radius: 4px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }
    th, td {
        text-align: left;
        padding: 10px;
        border-bottom: 1px solid #e1e4e8;
    }
    th {
        background: #f1f3f4;
        font-weight: 600;
    }
    ul { margin-left: 25px; margin-bottom: 12px; }
    li { margin-bottom: 5px; }
    .stack {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin: 10px 0;
    }
    .stack-item {
        background: #1a73e8;
        color: #fff;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 0.9em;
    }
    .footer {
        text-align: center;
        color: #7f8c8d;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #e1e4e8;
        font-size: 0.9em;
    }
</style>
</head>
<body>
<div class="container">

    <h1>Documentação - Teste de Processo Seletivo</h1>

    <p>Este documento descreve as informações necessárias para a realização do teste técnico do processo seletivo. O candidato deve implementar um <strong>CRUD completo</strong> da entidade <code>produtos</code>, integrando o backend (API) com o frontend.</p>

    <h2>Stack do Projeto</h2>
    <div class="stack">
        <span class="stack-item">Frontend: CodeIgniter 3</span>
        <span class="stack-item">Backend: Lumen / Laravel 10</span>
        <span class="stack-item">Banco: MySQL</span>
        <span class="stack-item">Docker Compose</span>
    </div>

    <div class="info-box">
        <strong>Ambiente já configurado:</strong> Todos os serviços estão prontos no <code>docker-compose</code>. Basta subir os containers para começar.
    </div>

    <h2>URLs de Acesso</h2>
    <table>
        <thead>
            <tr><th>Serviço</th><th>URL</th></tr>
        </thead>
        <tbody>
            <tr><td>Frontend</td><td><code>http://localhost/front/</code></td></tr>
            <tr><td>Backend (API)</td><td><code>http://localhost/api/</code></td></tr>
        </tbody>
    </table>

    <h2>Rotas em Funcionamento</h2>
    <p>As rotas abaixo já estão implementadas e podem ser usadas como referência para autenticação e consumo da API.</p>

    <h3>1. Login - Geração de Token</h3>
    <div class="route">
        <span class="badge badge-post">POST</span>
        <code>http://localhost/api/v1/login</code>
    </div>
    <p>Endpoint responsável por autenticar o usuário e retornar o token JWT que deverá ser usado nas demais requisições.</p>

    <h4>Credenciais de Teste</h4>
<pre><code>API_TESTE=http://localhost/api/
API_TESTE_LOGIN=teste@tintasbrazilian.com.br
API_TESTE_PASS=12345678</code></pre>

    <h4>Exemplo de Requisição</h4>
<pre><code>POST /api/v1/login HTTP/1.1
Host: localhost
Content-Type: application/json

{
    "email": "teste@tintasbrazilian.com.br",
    "password": "12345678"
}</code></pre>

    <h4>Exemplo de Resposta</h4>
<pre><code>{
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600
}</code></pre>

    <h3>2. Consulta de Usuário</h3>
    <div class="route">
        <span class="badge badge-get">GET</span>
        <code>http://localhost/api/v1/usuario/1</code>
    </div>
    <p>Endpoint protegido que retorna os dados do usuário pelo ID. Necessário enviar o token no header <code>Authorization</code>.</p>

    <h4>Exemplo de Requisição</h4>
<pre><code>GET /api/v1/usuario/1 HTTP/1.1
Host: localhost
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...</code></pre>

    <h4>Exemplo de Resposta</h4>
<pre><code>{
    "id": 1,
    "nome": "Usuário Teste",
    "email": "teste@tintasbrazilian.com.br",
    "created_at": "2026-04-28T12:00:00Z"
}</code></pre>

    <div class="warn-box">
        <strong>Atenção:</strong> Todas as rotas do CRUD de produtos devem exigir autenticação via token Bearer, da mesma forma que a rota de usuário.
    </div>

    <h2>Tarefa do Candidato</h2>
    <p>O candidato deve desenvolver um <strong>CRUD completo</strong> da entidade <code>produtos</code>, contemplando:</p>
    <ul>
        <li><strong>Backend (Lumen/Laravel 10):</strong> criar as rotas REST para listar, criar, visualizar, atualizar e remover produtos.</li>
        <li><strong>Frontend (CodeIgniter 3):</strong> criar as telas para listagem, cadastro, edição e exclusão dos produtos, consumindo a API.</li>
        <li><strong>Autenticação:</strong> todas as chamadas à API devem utilizar o token gerado pela rota de login.</li>
    </ul>

    <h3>Estrutura da Tabela <code>produtos</code></h3>
<pre><code>CREATE TABLE `produtos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
    `descricao` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
    `preco` DECIMAL(10,2) NOT NULL,
    `estoque` INT NOT NULL DEFAULT '0',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB;</code></pre>

    <h3>Rotas Sugeridas para o CRUD</h3>
    <table>
        <thead>
            <tr><th>Método</th><th>Rota</th><th>Descrição</th></tr>
        </thead>
        <tbody>
            <tr><td><span class="badge badge-get">GET</span></td><td><code>/api/v1/produtos</code></td><td>Lista todos os produtos</td></tr>
            <tr><td><span class="badge badge-get">GET</span></td><td><code>/api/v1/produtos/{id}</code></td><td>Retorna um produto específico</td></tr>
            <tr><td><span class="badge badge-post">POST</span></td><td><code>/api/v1/produtos</code></td><td>Cria um novo produto</td></tr>
            <tr><td><span class="badge badge-post">PUT</span></td><td><code>/api/v1/produtos/{id}</code></td><td>Atualiza um produto existente</td></tr>
            <tr><td><span class="badge badge-post">DELETE</span></td><td><code>/api/v1/produtos/{id}</code></td><td>Remove um produto</td></tr>
        </tbody>
    </table>

    <h2>Critérios de Avaliação</h2>
    <ul>
        <li>Organização e clareza do código</li>
        <li>Boas práticas de REST e Arquitetura</li>
        <li>Validação de dados (entrada e saída)</li>
        <li>Tratamento de erros e respostas adequadas (status HTTP)</li>
        <li>Integração funcional entre frontend e backend</li>
        <li>Uso correto da autenticação via token</li>
    </ul>

    <h2>Como Iniciar</h2>
<pre><code># Acessar o frontend
http://localhost/front/

# Acessar a API
http://localhost/api/v1/login</code></pre>

    <div class="footer">
        Documentação do Teste Técnico &middot; Boa sorte!
    </div>

</div>
</body>
</html>