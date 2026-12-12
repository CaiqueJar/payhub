FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
    libpq \
    icu-libs \
    libzip \
    git \
    unzip

RUN apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    libzip-dev \
    icu-dev \
    postgresql-dev\
&& docker-php-ext-install \
    intl \
    pdo_pgsql \
    zip \
    pcntl \
    opcache \
&& pecl install redis pcov \
&& docker-php-ext-enable redis pcov \
&& apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ARG UID=1000
ARG GID=1000
RUN apk add --no-cache shadow \
    && usermod -u ${UID} www-data \
    && groupmod -g ${GID} www-data

WORKDIR /var/www/html

USER www-data