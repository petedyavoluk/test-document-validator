FROM php:8.3-cli-alpine

RUN apk add --no-cache git unzip \
  && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
