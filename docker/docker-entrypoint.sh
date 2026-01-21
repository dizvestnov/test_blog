#!/bin/bash
set -e

# Установка зависимостей Composer, если vendor отсутствует
if [ ! -d "/var/www/html/vendor" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist
fi

# Компиляция SCSS в CSS
if [ -f "/var/www/html/scss/main.scss" ]; then
    echo "Compiling SCSS..."
    mkdir -p /var/www/html/public/css
    sass scss/main.scss public/css/main.css --style=compressed
fi

# Установка прав на директории
chown -R www-data:www-data /var/www/html/storage

exec "$@"
