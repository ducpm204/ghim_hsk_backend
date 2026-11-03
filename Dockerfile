FROM php:8.4-apache-bookworm AS php-base
RUN apt-get update && apt-get install -y --no-install-recommends \
    libcurl4-openssl-dev libicu-dev libonig-dev libzip-dev unzip \
    && docker-php-ext-install -j"$(nproc)" bcmath curl intl mbstring opcache pcntl pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html

FROM php-base AS build
COPY --from=composer:2.8 /usr/bin/composer /usr/local/bin/composer
COPY --from=node:22-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-bookworm-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm
COPY . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && npm ci --ignore-scripts && npm run build \
    && test -s public/build/manifest.json \
    && rm -rf node_modules

FROM php-base AS app
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
RUN a2enmod rewrite \
    && sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
    && printf '%s\n' \
    '<VirtualHost *:8080>' \
    '    DocumentRoot /var/www/html/public' \
    '    <Directory /var/www/html/public>' \
    '        AllowOverride All' \
    '        Require all granted' \
    '        Options -Indexes +FollowSymLinks' \
    '    </Directory>' \
    '    ErrorLog /proc/self/fd/2' \
    '    CustomLog /proc/self/fd/1 combined' \
    '</VirtualHost>' > /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' 'expose_php=Off' 'opcache.enable=1' 'upload_max_filesize=12M' 'post_max_size=13M' > /usr/local/etc/php/conf.d/production.ini \
    && chown -R www-data:www-data /var/run/apache2 /var/lock/apache2
COPY --from=build --chown=www-data:www-data /var/www/html /var/www/html
RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && ln -s /var/www/html/storage/app/public public/storage \
    && chown -R www-data:www-data storage bootstrap/cache
USER www-data
EXPOSE 8080
# The custom Laravel routing callback does not register the default /up route.
HEALTHCHECK --interval=30s --timeout=5s --start-period=30s CMD php -r "exit(@file_get_contents('http://127.0.0.1:8080/', false, stream_context_create(['http' => ['follow_location' => 0, 'timeout' => 4]])) === false ? 1 : 0);"
CMD ["apache2-foreground"]
