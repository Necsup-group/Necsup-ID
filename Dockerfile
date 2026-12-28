FROM php:8.4-apache

RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod rewrite \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'expose_php = Off\n' > "$PHP_INI_DIR/conf.d/side.ini" \
    && printf 'ServerTokens Prod\nServerSignature Off\nServerName localhost\n' > /etc/apache2/conf-enabled/side.conf \
    && sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:8080>/' /etc/apache2/sites-available/000-default.conf

COPY . /var/www/html/
# The API code goes beside the web root, so the apps can load it but nobody can open it
RUN mv /var/www/html/necsup-api /var/www/necsup-api \
    && chown root:root /var/www/html && chmod 755 /var/www/html

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --retries=3 CMD curl -fsS -o /dev/null http://localhost:8080/ || exit 1