serve: optimize route
	php artisan serve

optimize:
	php artisan optimize

route:
	php artisan route:list

dev: build
	npm run dev

build:
	npm run build

migrate-refresh:
	php artisan migrate:refresh --seed

migrate-up:
	php artisan migrate

migrate-down:
	php artisan db:wipe
