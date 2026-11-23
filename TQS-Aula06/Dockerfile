FROM php:8.4-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends curl libonig-dev libxml2-dev \
    && docker-php-ext-install dom mbstring xml xmlwriter \
    && pecl install pcov \
    && docker-php-ext-enable pcov \
    && curl -fsSL https://phar.phpunit.de/phpunit-11.phar -o /usr/local/bin/phpunit \
    && chmod +x /usr/local/bin/phpunit \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
