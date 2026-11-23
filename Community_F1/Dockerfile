# syntax=docker/dockerfile:1

FROM php:8.3-apache

# Installa il driver MySQL per PDO (serve per risolvere "could not find driver")
RUN docker-php-ext-install pdo pdo_mysql

# Usa la configurazione PHP di produzione
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Copia i file dell'app
COPY . /var/www/html

# Esegui Apache con un utente non privilegiato
USER www-data