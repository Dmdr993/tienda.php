FROM php:8.3-apache

RUN a2dismod mpm_event && a2enmod mpm_prefork && \
    rm -f /etc/apache2/mods-enabled/mpm_event.load && \
    rm -f /etc/apache2/mods-enabled/mpm_event.conf

RUN docker-php-ext-install mysqli \
    && a2enmod headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY proyecto/ /var/www/html/
COPY docker/php-production.ini /usr/local/etc/php/conf.d/production.ini
COPY docker/entrypoint.sh /usr/local/bin/app-entrypoint

RUN chmod +x /usr/local/bin/app-entrypoint

EXPOSE 80

ENTRYPOINT ["app-entrypoint"]
CMD ["apache2-foreground"]
