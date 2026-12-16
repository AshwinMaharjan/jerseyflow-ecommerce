# JerseyFlow - PHP 8.3 + Apache image for Render
FROM php:8.3-apache

# PHP extensions the app uses (curl is built in, used for Khalti)
RUN docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod rewrite alias

# PHP settings: product image uploads up to 20 MB, Nepal time zone
RUN { \
      echo "upload_max_filesize=20M"; \
      echo "post_max_size=25M"; \
      echo "memory_limit=256M"; \
      echo "date.timezone=Asia/Kathmandu"; \
      echo "display_errors=Off"; \
      echo "log_errors=On"; \
    } > /usr/local/etc/php/conf.d/jerseyflow.ini

# The code links to /jerseyflow-ecommerce/... (its XAMPP folder name).
# Serve the same files at that path too, so every link keeps working.
RUN { \
      echo "DirectoryIndex index.php homepage.php index.html"; \
      echo "Alias /jerseyflow-ecommerce /var/www/html"; \
    } > /etc/apache2/conf-enabled/jerseyflow.conf

# Copy the project
COPY . /var/www/html/

# Folders the app writes uploaded files into (must be writable by Apache)
RUN mkdir -p /var/www/html/uploads/products \
    && chown -R www-data:www-data /var/www/html

# Render tells the app which port to listen on through $PORT
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000
CMD ["apache2-foreground"]
