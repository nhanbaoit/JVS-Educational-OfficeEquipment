FROM wordpress:7.1.5-php8.3-apache

# Set Apache ServerName
RUN echo "ServerName wordpress.local" >> /etc/apache2/apache2.conf

# Copy custom PHP configuration (upload limits, memory, execution time)
COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html
