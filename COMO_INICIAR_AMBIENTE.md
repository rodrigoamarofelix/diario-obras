# 🚀 Como Iniciar o Ambiente de Desenvolvimento

## Opção 1: Usando Make (Recomendado)

### Iniciar o ambiente completo:
```bash
make init
```
Este comando vai:
- Criar o arquivo `.env` se não existir
- Construir as imagens Docker
- Iniciar todos os containers
- Instalar dependências do Composer
- Gerar chave da aplicação
- Executar migrations e seeders
- Instalar dependências do NPM

### Comandos úteis do Make:

```bash
# Ver todos os comandos disponíveis
make help

# Iniciar ambiente
make up

# Parar ambiente
make down

# Ver logs
make logs

# Acessar shell do PHP
make shell

# Executar migrations
make migrate

# Executar migrations + seeders
make migrate-seed

# Reiniciar ambiente
make restart
```

## Opção 2: Usando Docker Compose Direto

### Iniciar todos os serviços:
```bash
docker-compose up -d
```

### Executar migrations:
```bash
docker-compose exec php-fpm php artisan migrate
```

### Instalar dependências:
```bash
docker-compose exec php-fpm composer install
docker-compose exec node npm install
```

### Ver logs:
```bash
docker-compose logs -f
```

## 🗄️ Bancos de Dados

### PostgreSQL
- **Host:** `postgresql`
- **Port:** `5432`
- **Database:** `diarioobras_pg`
- **User:** `laravel_user`
- **Password:** `laravel_pass`

### MySQL
- **Host:** `mysql`
- **Port:** `3306`
- **Database:** `diarioobras`
- **User:** `laravel_user`
- **Password:** `laravel_pass`

### Ferramentas de Gerenciamento:
- **phpMyAdmin (MySQL):** http://localhost:8080
- **Adminer (PostgreSQL):** http://localhost:8081
- **Mailhog:** http://localhost:8025

## 🌐 URLs de Acesso

- **Aplicação:** http://localhost:3000
- **API:** http://localhost:3000/api
- **Email (Mailhog):** http://localhost:8025
- **Adminer (DB):** http://localhost:8081
- **phpMyAdmin:** http://localhost:8080

## 📦 Para Aplicar a Migration de Estoque

Depois que o ambiente estiver rodando:

```bash
# Opção 1: Usando Make
make migrate

# Opção 2: Docker Compose
docker-compose exec php-fpm php artisan migrate

# Ver migrations pendentes
docker-compose exec php-fpm php artisan migrate:status
```

## 🔧 Comandos Artisan Úteis

```bash
# Executar migração específica
make artisan migrate

# Ver status das migrations
make artisan migrate:status

# Rollback
make artisan migrate:rollback

# Executar seeders
make artisan db:seed
```

## 🐛 Troubleshooting

### Erro de permissões:
```bash
sudo chown -R $USER:$USER .
sudo chmod -R 755 .
```

### Reconstruir containers:
```bash
make down
docker-compose build --no-cache
make up
```

### Limpar tudo e começar do zero:
```bash
make down
docker volume prune -f
make clean
make init
```

## 📝 Configuração do .env

Edite o arquivo `.env` com suas configurações:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:3000

# PostgreSQL (principal)
DB_CONNECTION=pgsql
DB_HOST=postgresql
DB_PORT=5432
DB_DATABASE=diarioobras_pg
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass

# Cache
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
```

## ✅ Checklist de Inicialização

- [ ] Execute `make init` ou `docker-compose up -d`
- [ ] Verifique se todos os containers estão rodando: `docker-compose ps`
- [ ] Execute a migration de estoque: `make migrate`
- [ ] Acesse http://localhost:3000
- [ ] Verifique logs: `make logs`

## 🎯 Próximos Passos

Após iniciar o ambiente:

1. Execute a migration de estoque: `make migrate`
2. Teste as funcionalidades implementadas
3. Verifique o dashboard com as novas métricas
4. Teste o sistema de alertas de estoque

