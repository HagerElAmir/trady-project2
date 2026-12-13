FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    git unzip curl libzip-dev libpng-dev libonig-dev libxml2-dev sqlite3 libsqlite3-dev \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install zip mbstring exif pcntl bcmath gd pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

WORKDIR /var/www/html/trady
RUN composer install --no-dev --optimize-autoloader
RUN if [ -f package.json ]; then npm install --legacy-peer-deps || true; npm run build || true; fi
RUN if [ -d /var/www/html/tradyimage ]; then cp -r /var/www/html/tradyimage /var/www/html/trady/public/tradyimage; fi

ENV APACHE_DOCUMENT_ROOT /var/www/html/trady/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
RUN a2enmod rewrite headers

RUN mkdir -p /var/www/html/trady/database \
    && touch /var/www/html/trady/database/database.sqlite \
    && chown -R www-data:www-data /var/www/html/trady/storage /var/www/html/trady/bootstrap/cache /var/www/html/trady/database \
    && chmod -R 775 /var/www/html/trady/storage /var/www/html/trady/bootstrap/cache /var/www/html/trady/database

EXPOSE 80
