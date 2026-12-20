#!/bin/sh
set -e

cd /var/www/backend

if [ ! -f .env ]; then
  cp .env.example .env
fi

if [ -z "$APP_KEY" ]; then
  if ! grep -qE '^APP_KEY=.+' .env; then
    APP_KEY="$(php artisan key:generate --show --no-ansi | tr -d '\r\n')"
    export APP_KEY
  fi
fi

if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

attempts=0
until php artisan migrate --seed --force; do
  attempts=$((attempts + 1))
  if [ "$attempts" -ge 10 ]; then
    echo "Database is not reachable after $attempts attempts; aborting." >&2
    exit 1
  fi
  echo "Waiting for database (attempt $attempts/10)..."
  sleep 3
done

# --no-reload passes container env vars (DB_HOST=db, etc.) through to the child
# php -S server instead of letting it fall back to the bind-mounted host .env.
exec php artisan serve --no-reload --host=0.0.0.0 --port=8000
