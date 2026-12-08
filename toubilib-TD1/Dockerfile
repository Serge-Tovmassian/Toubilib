FROM php:8.5-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY composer.json composer.lock bootstrap.php ./
COPY src ./src
COPY bin ./bin
COPY config ./config
RUN composer install --no-dev --prefer-dist --no-scripts --no-interaction --optimize-autoloader
