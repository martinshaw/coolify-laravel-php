#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

mkdir -p \
  storage/app/public \
  storage/app/private \
  storage/framework/cache \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache \
  /var/log/supervisor \
  /etc/supervisor/conf.d

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Optional workers are copied in only when enabled so a single image covers
# Dockerfile-only and Compose deployments.
rm -f /etc/supervisor/conf.d/optional-*.conf

if [[ "${ENABLE_QUEUE:-true}" == "true" ]]; then
  cp /opt/coolify/supervisor/optional/queue.conf /etc/supervisor/conf.d/optional-queue.conf
fi

if [[ "${ENABLE_SCHEDULER:-true}" == "true" ]]; then
  cp /opt/coolify/supervisor/optional/scheduler.conf /etc/supervisor/conf.d/optional-scheduler.conf
fi

if [[ "${ENABLE_REVERB:-false}" == "true" ]]; then
  cp /opt/coolify/supervisor/optional/reverb.conf /etc/supervisor/conf.d/optional-reverb.conf
fi

if [[ "${INERTIA_SSR:-false}" == "true" ]]; then
  cp /opt/coolify/supervisor/optional/ssr.conf /etc/supervisor/conf.d/optional-ssr.conf
fi

if [[ "${RUN_MIGRATIONS:-true}" == "true" ]]; then
  echo "Running migrations..."
  php artisan migrate --force
fi

php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true
php artisan event:cache || true

exec supervisord -c /etc/supervisor/supervisord.conf -n
