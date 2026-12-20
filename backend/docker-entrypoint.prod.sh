#!/bin/sh
set -e

cd /var/www/backend

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
mkdir -p /var/www/frontend/public/uploads

if [ -z "$APP_KEY" ] && ! grep -qE '^APP_KEY=.+' .env 2>/dev/null; then
  APP_KEY="$(php artisan key:generate --show --no-ansi | tr -d '\r\n')"
  export APP_KEY
fi

attempts=0
until php artisan migrate --force; do
  attempts=$((attempts + 1))
  if [ "$attempts" -ge 15 ]; then
    echo "Database is not reachable after $attempts attempts; aborting." >&2
    exit 1
  fi
  echo "Waiting for database (attempt $attempts/15)..."
  sleep 3
done

if [ "$RUN_SEEDERS" = "true" ]; then
  waited=0
  while [ "$waited" -lt 90 ] && ! ls /var/www/frontend/public/templates/covers/tpl-*.jpg >/dev/null 2>&1; do
    sleep 2
    waited=$((waited + 2))
  done
  echo "RUN_SEEDERS=true - seeding database (waited ${waited}s for shared templates volume)..."
  php artisan db:seed --force
fi

php artisan config:cache >/dev/null 2>&1 || true
php artisan view:cache >/dev/null 2>&1 || true

echo "Backend starting (PHP_CLI_SERVER_WORKERS=${PHP_CLI_SERVER_WORKERS:-1})..."
exec php artisan serve --no-reload --host=0.0.0.0 --port=8000
