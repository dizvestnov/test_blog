FROM php:8.1-apache

RUN apt-get update \
    && apt-get install -y git zip unzip curl \
    && docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Установка Dart Sass из официального репозитория
RUN ARCH=$(uname -m) \
    && if [ "$ARCH" = "x86_64" ]; then ARCH="x64"; elif [ "$ARCH" = "aarch64" ]; then ARCH="arm64"; else ARCH="x64"; fi \
    && SASS_VERSION="1.97.2" \
    && curl -fsSL "https://github.com/sass/dart-sass/releases/download/${SASS_VERSION}/dart-sass-${SASS_VERSION}-linux-${ARCH}.tar.gz" -o /tmp/dart-sass.tar.gz \
    && tar -xzf /tmp/dart-sass.tar.gz -C /tmp \
    && mv /tmp/dart-sass /usr/local/lib/dart-sass \
    && ln -s /usr/local/lib/dart-sass/sass /usr/local/bin/sass \
    && rm -f /tmp/dart-sass.tar.gz \
    && sass --version

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Копируем конфигурацию Apache
COPY docker/apache-config.conf /etc/apache2/sites-available/000-default.conf

# Копируем entrypoint скрипт
COPY docker/docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Копируем composer файлы (для кэширования слоя Docker)
COPY composer.json composer.lock* ./

# Копируем остальные файлы проекта
COPY . /var/www/html

RUN chown -R www-data:www-data /var/www/html \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]

EXPOSE 80

CMD ["apache2-foreground"]
