FROM php:8.3-fpm-alpine

RUN docker-php-ext-install mysqli \
    && apk add --no-cache nginx netcat-openbsd

COPY proyecto/ /var/www/html/
COPY docker/php-production.ini /usr/local/etc/php/conf.d/production.ini
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/entrypoint.sh /usr/local/bin/app-entrypoint

RUN chmod +x /usr/local/bin/app-entrypoint

EXPOSE 80 8080

ENTRYPOINT ["app-entrypoint"]
CMD ["nginx", "-g", "daemon off;"]
