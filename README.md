# Wallet App — Sistema de Carteira Digital

Aplicação fullstack para gerenciamento de carteira digital com transferências entre usuários, controle de saldo e histórico de transações com paginação server-side.

---

## Visão Geral

O sistema permite:

- Autenticação via token (Laravel Sanctum)
- Consulta de saldo da carteira
- Transferência entre usuários
- Histórico de transações
- Filtros por tipo e período
- Paginação server-side

---

## Arquitetura & Decisões Técnicas

### Backend (Laravel) - 12
- API RESTful
- Autenticação com **Sanctum**
- Paginação nativa com `paginate()`
- Estrutura preparada para evolução

---

### Frontend (Vue 3)
- Composition API
- Componentização
- Fetch API + Bearer Token
- Bootstrap 5
- Tabulator (paginação remota integrada ao backend)

---

## Pré-requisitos

- PHP >= 8.1
- Composer
- Node.js >= 18
- NPM ou Yarn
- MySQL
- Git

---

## Instalação

### 1. Clonar o repositório

```bash
git clone https://github.com/wellsampaio/fintech-wallet-challenge.git
cd fintech-wallet-challenge
```

### 2. Instalar dependências

#### Backend
```bash
composer install
```

#### Frontend
```bash
npm install
```

---

## Configuração

### Criar `.env`
```bash
cp .env.example .env
```

### Configurar variáveis

```env
APP_NAME=WalletApp
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

APP_TIMEZONE=America/Sao_Paulo

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_wallet_digital
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
# CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

SANCTUM_STATEFUL_DOMAINS=localhost
SESSION_DOMAIN=localhost

VITE_APP_NAME="${APP_NAME}"
```

### Gerar chave
```bash
php artisan key:generate
```

---

## Banco de Dados

```bash
php artisan migrate
php artisan db:seed
```

---

## Execução

### Backend
```bash
php artisan serve
```
http://localhost:8000

### Frontend
```bash
npm run dev
```
http://localhost:5173

---


## Usuários para Teste

| Usuário | Email | Senha |
|--------|------|------|
| Usuário 1 | usuario1@teste.com | 123456 |
| Usuário 2 | usuario2@teste.com | 123456 |

---

## Executar Testes
```bash
php artisan test --filter=TransferServiceTest

php artisan test --filter=TransactionTest
```
## Deploy

https://fintech-wallet-challenge-production.up.railway.app/

---