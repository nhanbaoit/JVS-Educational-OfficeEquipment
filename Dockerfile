FROM wordpress:7.1.5-php8.3-apache

# Set Apache ServerName
RUN echo "ServerName wordpress.local" >> /etc/apache2/apache2.conf

# Copy custom PHP configuration (upload limits, memory, execution time)
COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Install WP-CLI
RUN curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /usr/local/bin/wp \
    && chmod +x /usr/local/bin/wp

# Copy custom entrypoint
COPY docker/entrypoint.sh /usr/local/bin/custom-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/custom-entrypoint.sh \
    && chmod +x /usr/local/bin/custom-entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["/usr/local/bin/custom-entrypoint.sh"]
CMD ["apache2-foreground"]
