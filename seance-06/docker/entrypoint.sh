#!/bin/sh
set -e

if [ -d /var/www/html/data ]; then
    chown -R www-data:www-data /var/www/html/data
    chmod -R 775 /var/www/html/data
fi

cd /var/www/html

if [ ! -f "$DB_FILE" ]; then
    php /var/www/html/init.php
fi

exec "$@"
