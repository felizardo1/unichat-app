#!/bin/sh
# Prepares the Laravel application each time the container starts:
# waits for MySQL, runs migrations and seeds demo data on first start.
set -e

# Wait for MySQL using PHP's own driver (pdo_mysql), the same one Laravel uses.
# The MariaDB "mysqladmin" client in this image cannot log in to MySQL 8.
echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
until php -r '
  try {
    new PDO("mysql:host=" . getenv("DB_HOST") . ";port=" . (getenv("DB_PORT") ?: 3306),
            getenv("DB_USERNAME"), getenv("DB_PASSWORD"));
    exit(0);
  } catch (Exception $e) {
    fwrite(STDERR, "  not ready: " . $e->getMessage() . PHP_EOL);
    exit(1);
  }'; do
  sleep 3
done
echo "MySQL is ready."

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
