FROM php:8.1-apache

# Copy application code into the container
COPY . /var/www/html

# Set permission agar Apache bisa membaca file

# Install extensions needed for MySQL (mysqli, pdo_mysql)
RUN apt-get update \
  && apt-get install -y --no-iAdd a MySQL service to docker-compose.yml and configure the app to use it? (I can implement and test the compose file.)nstall-recommends libzip-dev zip unzip \
  && docker-php-ext-install mysqli pdo pdo_mysql \
  && rm -rf /var/lib/apt/lists/* \
  && chown -R www-data:www-data /var/www/html \
  && chmod -R 755 /var/www/html

RUN a2enmod rewrite

EXPOSE 80

