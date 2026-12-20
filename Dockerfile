FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql mysqli

RUN { \
    echo "upload_max_filesize = 8M"; \
    echo "post_max_size = 12M"; \
    echo "memory_limit = 256M"; \
} > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html
COPY . /var/www/html/

RUN mkdir -p /opt/initial-img && cp -rn /var/www/html/assets/img/* /opt/initial-img/ || true
RUN chown -R www-data:www-data /var/www/html/assets/img

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh && chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
