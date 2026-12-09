#!/usr/bin/env bash
set -e

cd /var/www/html

PORT_NUM="${PORT:-8080}"

# Configure Apache to listen on dynamic platform PORT (e.g. Render, Railway, Koyeb)
sed -ri "s/^Listen [0-9]+/Listen ${PORT_NUM}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure runtime writable directories and storage symlink exist
mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    storage/app/private \
    storage/app/public \
    bootstrap/cache \
    database

rm -rf public/storage
ln -s ../storage/app/public public/storage

chown -R www-data:www-data storage bootstrap/cache database || true
chmod -R 775 storage bootstrap/cache || true

# Support DATABASE_URL injected by cloud platforms (Railway/Koyeb/Render/Fly)
if [ -z "${DB_URL:-}" ] && [ -n "${DATABASE_URL:-}" ]; then
    export DB_URL="${DATABASE_URL}"
    if [ -z "${DB_CONNECTION:-}" ]; then
        case "${DATABASE_URL}" in
            postgres://*|postgresql://*) export DB_CONNECTION="pgsql" ;;
            mysql://*|mariadb://*) export DB_CONNECTION="mysql" ;;
        esac
    fi
fi

# Ensure valid 32-byte Laravel AES-256-CBC APP_KEY (normalizes random platform secrets too)
NORMALIZED_KEY=$(php -r '
$raw = getenv("APP_KEY") ?: "";
if (str_starts_with($raw, "base64:")) {
    $decoded = base64_decode(substr($raw, 7), true);
    if ($decoded !== false && strlen($decoded) === 32) {
        echo $raw;
        exit(0);
    }
}
if (strlen($raw) === 32) {
    echo $raw;
    exit(0);
}
$seed = $raw !== "" ? $raw : bin2hex(random_bytes(32));
echo "base64:" . base64_encode(hash("sha256", $seed, true));
')
export APP_KEY="${NORMALIZED_KEY}"

# Fall back to local SQLite file if neither DB_URL nor external DB_HOST is configured
if [ -z "${DB_URL:-}" ] && [ -z "${DB_HOST:-}" ] && [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    export DB_CONNECTION="sqlite"
    export DB_DATABASE="/var/www/html/database/database.sqlite"
    touch "${DB_DATABASE}"
    chown www-data:www-data "${DB_DATABASE}" || true
fi

# Refresh stale caches & ensure package manifest is up to date
php artisan optimize:clear || true
php artisan package:discover --ansi || true

# Retry migrations gracefully while managed PostgreSQL/MySQL is initializing
ATTEMPT=1
MAX_ATTEMPTS=12
until php artisan migrate --force; do
    if [ "${ATTEMPT}" -ge "${MAX_ATTEMPTS}" ]; then
        echo "Database migration failed after ${MAX_ATTEMPTS} attempts."
        exit 1
    fi
    echo "Waiting for database connection (${ATTEMPT}/${MAX_ATTEMPTS})..."
    ATTEMPT=$((ATTEMPT + 1))
    sleep 2
done

# Auto-seed demo accounts and curated 2-stroke spare parts on first boot
USER_COUNT=$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    echo \App\Models\User::count();
} catch (\Throwable $e) {
    echo "0";
}
')

if [ "${USER_COUNT}" = "0" ]; then
    php artisan db:seed --force
fi

php artisan route:cache || true
php artisan view:cache || true

# Ensure Apache (www-data) owns all generated cache, sqlite, and log files
chown -R www-data:www-data storage bootstrap/cache database || true
chmod -R 775 storage bootstrap/cache || true

exec apache2-foreground
