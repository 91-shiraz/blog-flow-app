#!/usr/bin/env bash
set -euo pipefail

APP_DIR="${APP_DIR:-/opt/blogflow}"
cd "$APP_DIR"

composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
php artisan migrate --force
php artisan optimize

sudo systemctl restart blogflow
