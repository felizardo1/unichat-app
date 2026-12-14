#!/bin/sh
# Prepares the Laravel application each time the container starts:
# waits for MySQL, runs migrations and seeds demo data on first start.
set -e

echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
until mysqladmin ping -h"${DB_HOST}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" --silent; do
  sleep 2
done

# APP_KEY must be set in .env (see README, step 2)
if [ -z "${APP_KEY}" ]; then
  echo "ERROR: APP_KEY is empty. Set it in .env before starting (see README)." >&2
  exit 1
fi

php artisan package:discover --ansi
php artisan migrate --force

# Seed demo accounts only once (when no users exist yet)
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tail -n1)
if [ "${USER_COUNT}" = "0" ]; then
  php artisan db:seed --class=UniChatDemoSeeder --force
fi

php artisan storage:link 2>/dev/null || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
