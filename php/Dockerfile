FROM php:7.4-apache

RUN sed -i -e 's/deb.debian.org/archive.debian.org/g' -e 's|security.debian.org|archive.debian.org/debian-security|g' -e '/bullseye-updates/d' /etc/apt/sources.list

RUN apt-get update && apt-get install -y libonig-dev libzip-dev git vim unzip && \
    docker-php-ext-install pdo_mysql mysqli mbstring zip && \
    a2enmod rewrite

WORKDIR /var/www/src

COPY --from=composer:2.2.5 /usr/bin/composer /usr/bin/composer