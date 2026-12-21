# CookieSuite

CookieSuite is a web interface for managing cookie production. This Laravel-based application allows users to create, edit, view, and delete records of cookie production. Whenever a record is created, a notification mail is sent to `ADMIN_MAIL`.

## Requirements

- Docker with Compose v2
- `make`

PHP, Composer and Postgres do not need to be installed locally. Everything runs in containers.

## Stack

- PHP 8.4 / Laravel 13, PostgreSQL 16
- Docker Compose services: `app` (php-fpm), `queue` (worker for mails), `nginx`, `database`, `mail` (Mailpit locally, Postfix in production)

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/chriswinzen/CookieSuite.git
cd CookieSuite
```

### 2. Create the `.env` file

| | local | production |
|---|---|---|
| Env file | `.env` (template: `.env.example`) | `.env.production` (template: `.env.production.example`) |
| Compose files | `compose.yml` + `compose.local.yml` | `compose.yml` + `compose.production.yml` |
| Project name | `cookie-suite` | `cookiecraft` |
| Code | mounted from the working copy, debug on | baked into the image, debug off, caches enabled |
| Mail | Mailpit (`http://127.0.0.1:8025`) | Postfix |
| Auth | HTTP Basic Auth | HTTP Basic Auth |
| Database | additionally published on `127.0.0.1:5432` | only reachable inside the Docker network |

```bash
cp .env.example .env                           # local
cp .env.production.example .env.production     # production
```

All configuration comes from these files. Set at least `DB_PASSWORD` and `ADMIN_PASSWORD_HASH` (and `APP_KEY`, `POSTFIX_HOSTNAME` for production).

**HTTP Basic Auth is required in every environment** (`ADMIN_USER`, `ADMIN_PASSWORD_HASH`). Without `ADMIN_PASSWORD_HASH` the application responds with 503. Generate a hash with:

```bash
php -r 'echo password_hash("your-password", PASSWORD_BCRYPT);'
```

Wrap the hash in single quotes in the env file, so that `$` is not interpolated.

### 3. Start the stack

```bash
make up                  # local (default)
make up ENV=production   # production
```

The application is available at `http://127.0.0.1:8585` (configurable via `HTTP_PORT`). In production, put a TLS-terminating reverse proxy in front of it.

### 4. Generate an application key (first start only)

```bash
make artisan ARGS="key:generate"
```

Migrations run automatically when the `app` container starts (`RUN_MIGRATIONS=true`).

## Usage

```bash
make logs                              # follow logs
make ps                                # list containers
make artisan ARGS="migrate:status"     # run any artisan command
make shell                             # shell in the app container
make down                              # stop the stack
```

Add `ENV=production` to target the production stack.

## Scheduler

`make schedule` runs `php artisan schedule:run` once, without a TTY, so it can be called from cron:

```cron
* * * * * /usr/bin/make -C /path/to/CookieSuite schedule ENV=production >> /var/log/cookiesuite-scheduler.log 2>&1
```

The `app` container must be running. Make sure the cron user may use Docker and can write to the log file.

## Mail in production

`POSTFIX_HOSTNAME` must match the reverse DNS of the sender domain. SPF and DKIM have to be configured in DNS, otherwise mails will most likely end up in spam.

## Development

```bash
make test    # PHPUnit (in-memory SQLite, see phpunit.xml)
make pint    # code style
make stan    # static analysis (Larastan)
```

The tests never touch the application database: `phpunit.xml` and `make test` force SQLite and the `testing` environment. CI (`.github/workflows/ci.yml`) runs Pint, Larastan and PHPUnit.
