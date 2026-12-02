#!/bin/sh
# Arranque en Render: crea las tablas, siembra datos y levanta el servidor.
set -e

php artisan migrate --force
php artisan db:seed --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
