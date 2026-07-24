#!/bin/sh
set -eu

http_port="${PORT:-80}"

case "$http_port" in
    ''|*[!0-9]*)
        echo "El puerto HTTP no es valido: $http_port" >&2
        exit 1
        ;;
esac

sed -ri "s/^Listen [0-9]+$/Listen ${http_port}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${http_port}>/" \
    /etc/apache2/sites-available/000-default.conf

echo 'ServerName 127.0.0.1' > /etc/apache2/conf-available/servername.conf
a2enconf servername >/dev/null

apache2ctl configtest
echo "Apache configurado para escuchar en 0.0.0.0:${http_port}."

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

exec "$@"
