# syntax=docker/dockerfile:1.7
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN --mount=type=secret,id=proxy_ca \
    if [ -r /run/secrets/proxy_ca ]; then export NODE_EXTRA_CA_CERTS=/run/secrets/proxy_ca; fi; \
    npm ci --ignore-scripts
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

FROM composer:2 AS composer-bin

FROM php:8.5-fpm-alpine
WORKDIR /var/www/html
RUN --mount=type=bind,source=.,target=/src \
    --mount=type=bind,from=composer-bin,source=/usr/bin/composer,target=/usr/bin/composer \
    --mount=type=bind,from=assets,source=/app/public/build,target=/asset-build \
    --mount=type=secret,id=proxy_ca \
    set -eu; \
    if [ -r /run/secrets/proxy_ca ]; then \
        export COMPOSER_CAFILE=/run/secrets/proxy_ca; \
        cp /etc/ssl/certs/ca-certificates.crt /tmp/original-ca; \
        cat /run/secrets/proxy_ca >> /etc/ssl/certs/ca-certificates.crt; \
    fi; \
    apk add --no-cache nginx supervisor libpq; \
    apk add --no-cache --virtual .build-deps $PHPIZE_DEPS libpq-dev; \
    docker-php-ext-install -j"$(nproc)" pcntl pdo_pgsql; \
    apk del .build-deps; \
    cp -a /src/. .; \
    chmod -R a+rX .; \
    mkdir -p public/build /var/lib/inboxdrill; \
    cp -a /asset-build/. public/build/; \
    composer install --no-dev --no-interaction --prefer-dist --classmap-authoritative; \
    cp docker/nginx.conf /etc/nginx/nginx.conf; \
    cp docker/supervisord.conf /etc/supervisord.conf; \
    cp docker/php-fpm.conf /usr/local/etc/php-fpm.d/zzz-inboxdrill.conf; \
    chown -R www-data:www-data storage bootstrap/cache /var/lib/inboxdrill; \
    chmod +x docker/entrypoint.sh; \
    if [ -f /tmp/original-ca ]; then cat /tmp/original-ca > /etc/ssl/certs/ca-certificates.crt; rm /tmp/original-ca; fi

ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
USER www-data
EXPOSE 8080
ENTRYPOINT ["/var/www/html/docker/entrypoint.sh"]
CMD ["web"]
