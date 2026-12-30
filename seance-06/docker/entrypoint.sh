#!/bin/sh
set -e

cd /var/www/html

if [ ! -f "$DB_FILE" ]; then
    php /var/www/html/init.php
fi

exec "$@"
