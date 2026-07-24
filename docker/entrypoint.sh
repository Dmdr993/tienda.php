#!/bin/sh
set -eu

http_port="${PORT:-8080}"

case "$http_port" in
    ''|*[!0-9]*)
        echo "El puerto HTTP no es valido: $http_port" >&2
        exit 1
        ;;
esac

sed -i \
    -e "s/listen 8080;/listen ${http_port};/" \
    -e "s/listen \\[::\\]:8080;/listen [::]:${http_port};/" \
    /etc/nginx/http.d/default.conf

nginx -t
echo "Nginx configurado para escuchar en 0.0.0.0:${http_port}."

attempt=1
max_attempts=30

until php /var/www/html/scripts/init_db.php; do
    if [ "$attempt" -ge "$max_attempts" ]; then
        echo "No se pudo preparar MySQL despues de $max_attempts intentos." >&2
        exit 1
    fi

    echo "MySQL aun no esta disponible. Reintento $attempt/$max_attempts..." >&2
    attempt=$((attempt + 1))
    sleep 2
done

php-fpm -D

exec "$@"
