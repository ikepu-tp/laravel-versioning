# syntax=docker/dockerfile:1
ARG PHP_VERSION=8.3
FROM php:${PHP_VERSION}-cli

# WSL(Ubuntu)のユーザーとUID/GIDを合わせ、bind mountのファイル権限ずれを防ぐ
ARG UID=1000
ARG GID=1000

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip zip curl ca-certificates libzip-dev libicu-dev libsqlite3-dev \
    && docker-php-ext-install -j"$(nproc)" zip intl pcntl bcmath pdo_sqlite \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-dev.ini

RUN (getent group ${GID} || groupadd -g ${GID} dev) \
    && useradd -m -u ${UID} -g ${GID} -s /bin/bash dev

USER dev
WORKDIR /app
