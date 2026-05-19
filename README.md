# Cadastro de Pessoas — PHP + MySQL + Nginx

Aplicação web para cadastrar **nome**, **sobrenome** e **endereço**, usando Docker Compose.

## Arquitetura

```
Host :8080 → Nginx (web) :8080 → PHP+Apache (app) :80 → MySQL (db) :3306
```

| Serviço | Imagem            | Porta | Volume      |
|---------|-------------------|-------|-------------|
| db      | mysql:8.0         | 3306  | db-data     |
| app     | php:8.2-apache    | 80    | app-code    |
| web     | nginx:alpine      | 8080  | web-data    |

## Como rodar

```bash
# Clonar o repositório
git clone <url-do-repositorio>
cd <pasta>

# Subir os containers
docker compose up -d

# Acessar no navegador
http://localhost:8080
```

## Como parar

```bash
docker compose down
```

## Como parar e remover os volumes

```bash
docker compose down -v
```
