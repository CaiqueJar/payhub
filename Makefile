.PHONY: install up down sh logs migrate fresh test lint stan

install:
	docker compose exec app composer install
	docker compose exec app php artisan key:generate

up: 
	docker compose up -d

down:
	docker compose down

sh:
	docker compose exec app sh

migrate:
	docker compose exec app php artisan migrate

fresh:
	docker compose exec app php artisan migrate:fresh --seed

logs:
	docker compose logs -f

test:
	docker compose exec app composer test

lint:
	docker compose exec app composer lint

stan:
	docker compose exec app composer stan