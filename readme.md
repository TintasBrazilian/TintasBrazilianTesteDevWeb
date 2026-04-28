# Teste Técnico - Processo Seletivo

Este repositório contém o ambiente preparado para a realização do teste técnico do processo seletivo. O candidato deverá implementar um **CRUD completo** da entidade `produtos`, com backend em API e visualização no frontend.

## Stack do Projeto

- **Frontend:** CodeIgniter 3
- **Backend:** Lumen / Laravel 10
- **Banco de Dados:** MySQL
- **Servidor Web:** Nginx
- **Orquestração:** Docker Compose

## Estrutura do Projeto

```
.
├── api/                # Backend (Lumen / Laravel 10)
├── front/              # Frontend (CodeIgniter 3)
├── nginx/              # Configurações do Nginx
└── docker-compose.yml  # Orquestração dos containers
```

## Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/install/)

## Instalação e Execução

O ambiente já está totalmente configurado. Para subir o projeto, basta seguir os passos abaixo:

### 1. Clonar o repositório

```bash
git clone <url-do-repositorio>
cd <nome-do-repositorio>
```

### 2. Copiar o arquivo de ambiente da API

```bash
cp api/.env.example api/.env
```

### 3. Subir os containers

```bash
docker-compose up -d
```

Pronto! O ambiente estará disponível nos endereços abaixo.

OBS: O banco já é criado automaticamente com o docker-compose, migration e seeders existem no projeto e são executados no entrypoint da api.

## URLs de Acesso

| Serviço  | URL                          |
|----------|------------------------------|
| Frontend | `http://localhost/front/`    |
| Backend  | `http://localhost/api/`      |

## Credenciais de Teste

```dotenv
API_TESTE=http://localhost/api/
API_TESTE_LOGIN=teste@tintasbrazilian.com.br
API_TESTE_PASS=12345678
```

## Rotas em Funcionamento

As rotas abaixo já estão implementadas e servem como referência para autenticação e consumo da API.

### POST `/api/v1/login`

Autentica o usuário e retorna o token JWT.

**Requisição:**

```json
{
    "email": "teste@tintasbrazilian.com.br",
    "password": "12345678"
}
```

**Resposta:**

```json
{
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600
}
```

### GET `/api/v1/usuario/1`

Endpoint protegido que retorna os dados do usuário pelo ID. Necessário enviar o token no header.

**Header:**

```
Authorization: Bearer <token>
```

## Tarefa do Candidato

Implementar um **CRUD completo** da entidade `produtos`, contemplando:

- **Backend (Lumen/Laravel 10):** criar as rotas REST para listar, criar, visualizar, atualizar e remover produtos.
- **Frontend (CodeIgniter 3):** criar as telas para listagem, cadastro, edição e exclusão dos produtos, consumindo a API.
- **Autenticação:** todas as chamadas à API devem utilizar o token gerado pela rota de login.

### Estrutura da Tabela `produtos`

```sql
CREATE TABLE `produtos` (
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
ENGINE=InnoDB;
```

### Rotas Sugeridas para o CRUD

| Método | Rota                     | Descrição                       |
|--------|--------------------------|---------------------------------|
| GET    | `/api/v1/produtos`       | Lista todos os produtos         |
| GET    | `/api/v1/produtos/{id}`  | Retorna um produto específico   |
| POST   | `/api/v1/produtos`       | Cria um novo produto            |
| PUT    | `/api/v1/produtos/{id}`  | Atualiza um produto existente   |
| DELETE | `/api/v1/produtos/{id}`  | Remove um produto               |

## Critérios de Avaliação

- Organização e clareza do código
- Boas práticas de REST e Arquitetura
- Validação de dados (entrada e saída)
- Tratamento de erros e respostas adequadas (status HTTP)
- Integração funcional entre frontend e backend
- Uso correto da autenticação via token

## Comandos Úteis

```bash
# Subir os containers
docker-compose up -d

# Parar os containers
docker-compose down

# Visualizar os logs
docker-compose logs -f

# Acessar o container da API
docker-compose exec api bash

# Acessar o container do front
docker-compose exec front bash
```

## Entrega

O candidato deverá:

1. Realizar um fork deste repositório (ou criar um novo repositório com o código).
2. Desenvolver a solução em uma branch própria.
3. Enviar o link do repositório com as instruções para execução, caso tenha alterações no processo de instalação.

---

Boa sorte!