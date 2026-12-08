FROM php:8.3-cli

RUN pecl install mongodb \
    && docker-php-ext-enable mongodb

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/php