ENV ?= local
ENV_FILE := $(if $(filter production,$(ENV)),.env.production,.env)
DC := docker compose --env-file $(ENV_FILE) -f compose.yml -f compose.$(ENV).yml
RUN := $(DC) run --rm --no-deps -e RUN_MIGRATIONS=false

.PHONY: up down build logs ps config artisan schedule test pint stan shell

up:      ## Start the stack: make up ENV=local|production
	$(DC) up -d --build
down:
	$(DC) down
build:
	$(DC) build
logs:
	$(DC) logs -f --tail=100
ps:
	$(DC) ps
config:  ## Show the merged configuration (contains secrets!)
	$(DC) config
artisan: ## make artisan ARGS="migrate:status"
	$(DC) exec app php artisan $(ARGS)
schedule: ## Run the Laravel scheduler once (for cron, no TTY): make schedule ENV=production
	$(DC) exec -T app php artisan schedule:run
shell:
	$(DC) exec app bash
test:    ## local only (needs dev dependencies)
	$(RUN) -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: app vendor/bin/phpunit
pint:
	$(RUN) app vendor/bin/pint
stan:
	$(RUN) app vendor/bin/phpstan analyse --memory-limit=1G
