#!/bin/bash
set -euo pipefail

mkdir -p /var/www/html/writable/cache \
    /var/www/html/writable/debugbar \
    /var/www/html/writable/logs \
    /var/www/html/writable/session \
    /var/www/html/writable/uploads

chown -R www-data:www-data /var/www/html/writable

exec docker-php-entrypoint apache2-foreground
