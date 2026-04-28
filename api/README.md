# Descrição

Este é o guia de como rodar todo o sistema web da tintas brazillian. Caso for rodar localmente para desenvolvimento, não é necessario fazer clone de todos os projetos, você pode ajustar como bem entender o docker compose para utilizar apenas o que for necessário para o desenvolvimento de novas features ou manutenção.

## Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/) instalado
- [Docker Compose](https://docs.docker.com/compose/install/) instalado (geralmente já incluso no Docker Desktop)

---

## Estrutura do ecosistema Web

- `representantes` - Front-end do sistema web (porta 9000)
- `web-producao` - Front-end do sistema web (porta 9001)
- `representantes-industria` - Front-end do sistema web (porta 9002)
- `web-api-pedidos` - API responsável pelos pedidos (porta 3040)
- `web-api-produtos` - API responsável pelos produtos (porta 3020)
- `web-api-clientes` - API responsável pelos clientes (porta 3030)
- `web-api-representantes` - API responsável pelos representantes (porta 3010)
- `web-api-transportadoras` - API responsável pelas transportadoras (porta 3100)
- `web-api-funcionarios` - API responsável pelas funcionarios (porta 3050)
- `nginx` -  Diretório responsável por lidar com URL's e configurações do servidor
- `docker-compose.yml` -  Arquivo docker

Todos os projetos utilizam o mesmo network Docker chamado `brazilian` para comunicação interna.

---

# Projeto de APIs + Front-end PHP com Docker Compose

Este projeto contém múltiplas APIs PHP organizadas em serviços Docker separados, orquestrados pelo Docker Compose. Cada API roda em seu próprio container e está mapeada para uma porta específica, facilitando o desenvolvimento e a execução isolada.

## Como usar

### 1. Crie sua pasta principal

```bash
mkdir API-WEB
```

### 2. Navegue na pasta criada

```bash
cd API-WEB
```

### 3. clone todos os repositórios que fazem parte da network

```bash
git clone https://github.com/tibrazilian/web-api-clientes.git
git clone https://github.com/tibrazilian/web-api-pedidos.git
git clone https://github.com/tibrazilian/web-api-produtos.git
git clone https://github.com/tibrazilian/web-api-representantes.git
git clone https://github.com/tibrazilian/web-api-transportadoras.git
git clone https://github.com/tibrazilian/web-api-funcionarios.git
git clone https://github.com/tibrazilian/representantes.git
git clone https://github.com/tibrazilian/web-producao.git
```

### 4. Crie uma pasta para rodar o servidor com nginx.

```bash
mkdir nginx
```

### 5. Crie um arquivo de configuração.

```bash
touch default.conf
```

### 6. Edite o arquivo default.conf e coloque a seguinte configuração.

```
server {
    listen 80;

    location /web-producao/ {
        rewrite ^/web-producao/?(.*)$ /$1 break;
        proxy_pass http://web-producao:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
    }

    location ^~ /web-producao/assets/ {
        alias /var/www/web-producao/assets/;
        access_log off;
        expires 1d;
    }

    location /representantes/ {
        rewrite ^/representantes/?(.*)$ /$1 break;
        proxy_pass http://representantes:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
    }

    location ^~ /representantes/assets/ {
        alias /var/www/representantes/assets/;
        access_log off;
        expires 1d;
    }

    location /representantes-industria/ {
        rewrite ^/representantes-industria/?(.*)$ /$1 break;
        proxy_pass http://representantes-industria:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
    }

    location ^~ /representantes-industria/assets/ {
        alias /var/www/representantes-industria/assets/;
        access_log off;
        expires 1d;
    }

    ##APIS
    location /api/pedidos/ {
        proxy_pass http://web-api-pedidos:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    location /api/produtos/ {
        proxy_pass http://web-api-produtos:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    location /api/clientes/ {
        proxy_pass http://web-api-clientes:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    location /api/representantes/ {
        proxy_pass http://web-api-representantes:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    location /api/transportadoras/ {
        proxy_pass http://web-api-transportadoras:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    location /api/funcionarios/ {
        proxy_pass http://web-api-funcionarios:9000/;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

### 7. Ajuste o .env de cada projeto clonado com base no .env.example

### 8. coloque o docker compose na pasta API-WEB separado dos outros projetos.

- `web-api-padrao` - Possui o docker compose
- `web-frontend-padrao` - Possui o docker compose

### 9. Rode o build.

```bash
docker compose build -no--cache
```

### 10. suba a aplicação após o build.

```bash
docker compose up
```

### 11. Acesse o sistema em:
- `http://{ip}/representantes/Login` - Sistema Representantes
- `http://{ip}/web-producao` - Mapa de produção
- `http://{ip}/api/{nome-configurado-nginx}` - api
- `http://{ip}:{porta}/api/documentation` - Swagger das API's. obs: Não foi configurado com nginx


### Considerações finais:

Para projetos frontend não esqueça de mudar no index.php da raiz production para development

```bash
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'production');
```

para: 

```bash
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');
