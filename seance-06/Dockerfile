# ═══════════════════════════════════════════════════════════
# STAGE 1 : BUILD (contient Composer, Git, etc.)
# ═══════════════════════════════════════════════════════════
FROM composer:2 AS builder

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --optimize


# ═══════════════════════════════════════════════════════════
# STAGE 2 : RUNTIME (image finale — sans Composer, sans Git)
# ═══════════════════════════════════════════════════════════
FROM php:8.3-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
COPY docker/apache.conf /etc/apache2/conf-available/application.conf
RUN a2enconf application

WORKDIR /var/www/html

# Copie UNIQUEMENT le code + vendor/ déjà installés depuis le stage 1
COPY --from=builder /app /var/www/html

RUN mkdir -p data && chown -R www-data:www-data data

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]