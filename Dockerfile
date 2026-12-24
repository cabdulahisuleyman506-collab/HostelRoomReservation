FROM php:8.3-apache-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libpng-dev libjpeg62-turbo-dev \
    && docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring gd \
    && rm -rf /var/lib/apt/lists/* \
    && a2dismod mpm_event mpm_worker \
    && a2enmod mpm_prefork \
    && sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '\n<Directory /var/www/html/public>\n    Options -Indexes\n    AllowOverride None\n    Require all granted\n</Directory>\n' >> /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY app/ ./app/
COPY config/ ./config/
COPY public/ ./public/
COPY routes/ ./routes/
COPY docker/start.sh /usr/local/bin/hostel-start
RUN mkdir -p storage/sessions storage/rate-limits storage/logs storage/uploads \
    && chown -R www-data:www-data storage \
    && chmod 755 /usr/local/bin/hostel-start

CMD ["/usr/local/bin/hostel-start"]
