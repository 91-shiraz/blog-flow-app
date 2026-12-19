#!/usr/bin/env bash
set -euo pipefail

APP_DIR="${APP_DIR:-/opt/blogflow}"
cd "$APP_DIR"

composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
test -s .env
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
php artisan storage:link || true

sudo systemctl restart blogflow
sudo systemctl is-active --quiet blogflow
