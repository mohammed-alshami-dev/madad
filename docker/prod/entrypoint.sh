#!/bin/sh
set -e
cd /var/www/html

case "${APP_KEY:-}" in
    base64:?*) ;;
    *) echo "ERROR: APP_KEY is empty in .env.prod. Generate one with: openssl rand -base64 32  and set APP_KEY=base64:<that value>" >&2; exit 1 ;;
esac

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

# Seed the starter content once (campaigns, categories, slider, settings, admin account)
if [ "${SEED_ON_FIRST_RUN:-true}" = "true" ] && [ ! -f storage/.seeded ]; then
    php artisan db:seed --class=DatabaseSeeder --force && php artisan db:seed --class=ContentSeeder --force
    touch storage/.seeded
fi

exec supervisord -c /etc/supervisord.conf
