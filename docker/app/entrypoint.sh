#!/bin/sh
# Підготовка Laravel перед стартом PHP-FPM. Безпечно виконується при кожному перезапуску.
set -e
cd /var/www/html

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache

# Ключ шифрування: з docker/.env, а якщо його немає, генерується один раз і зберігається у volume.
if [ -z "$APP_KEY" ]; then
    if [ ! -s storage/app/.app_key ]; then
        php -r 'echo "base64:".base64_encode(random_bytes(32));' > storage/app/.app_key
    fi
    APP_KEY="$(cat storage/app/.app_key)"
    export APP_KEY
fi

echo "Чекаю на базу даних..."
export EP_HOST="$DB_HOST" EP_PORT="$DB_PORT" EP_USER="$DB_USERNAME" EP_PASS="$DB_PASSWORD" EP_DB="$DB_DATABASE"
i=0
until php scripts/db.php ping 2>/dev/null; do
    i=$((i + 1))
    if [ "$i" -ge 60 ]; then echo "База даних недоступна"; exit 1; fi
    sleep 2
done

php artisan package:discover --ansi
php artisan migrate --force

if [ "$(php scripts/db.php users)" = "0" ]; then
    echo "Порожня база: завантажую демонстраційні дані"
    php artisan db:seed --force
    if [ -n "$ADMIN_PASSWORD" ]; then
        php scripts/db.php admin-password
        echo "Пароль адміністратора замінено на значення ADMIN_PASSWORD"
    fi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache
exec "$@"
