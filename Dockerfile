# Runs this repo's WordPress code on PHP + Apache.
# Works locally (docker compose) and on Google Cloud Run.
FROM php:8.3-apache

RUN apt-get update \
	&& apt-get install -y --no-install-recommends libjpeg-dev libpng-dev libzip-dev libwebp-dev \
	&& docker-php-ext-configure gd --with-jpeg --with-webp \
	&& docker-php-ext-install -j"$(nproc)" mysqli gd zip exif opcache \
	&& a2enmod rewrite expires headers \
	&& rm -rf /var/lib/apt/lists/*

# Cloud Run sends traffic to $PORT (default 8080); locally we keep 80.
ENV PORT=80
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
	&& sed -i 's/:80>/:${PORT}>/' /etc/apache2/sites-available/000-default.conf \
	&& sed -i 's#</VirtualHost>#<Directory /var/www/html>\n\tAllowOverride All\n</Directory>\n</VirtualHost>#' /etc/apache2/sites-available/000-default.conf

COPY --chown=www-data:www-data . /var/www/html/
