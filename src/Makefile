APP_CONTAINER=app

up:
	docker compose up -d --build

down:
	docker compose down

restart:
	docker compose down && docker compose up -d --build

bash:
	docker compose exec $(APP_CONTAINER) bash

artisan:
	docker compose exec $(APP_CONTAINER) php artisan $(c)

migrate:
	docker compose exec $(APP_CONTAINER) php artisan migrate

fresh:
	docker compose exec $(APP_CONTAINER) php artisan migrate:fresh --seed

seed:
	docker compose exec $(APP_CONTAINER) php artisan db:seed

composer:
	docker compose exec $(APP_CONTAINER) composer install

npm:
	docker compose exec $(APP_CONTAINER) npm install

npm-dev:
	docker compose exec $(APP_CONTAINER) npm run dev

clear:
	docker compose exec $(APP_CONTAINER) php artisan cache:clear
	docker compose exec $(APP_CONTAINER) php artisan config:clear
	docker compose exec $(APP_CONTAINER) php artisan route:clear
	docker compose exec $(APP_CONTAINER) php artisan view:clear