#!/bin/sh
set -eu

http_port="${PORT:-8080}"

case "$http_port" in
    ''|*[!0-9]*)
        echo "El puerto HTTP no es valido: $http_port" >&2
        exit 1
        ;;
esac

listen_ports=""
listen_directives=""

add_listen_port() {
    port="$1"

    case " $listen_ports " in
        *" $port "*) return ;;
    esac

    listen_ports="${listen_ports} ${port}"
    listen_directives="${listen_directives}    listen ${port};
    listen [::]:${port};
"
}

add_listen_port "$http_port"
add_listen_port "8080"
add_listen_port "80"

awk -v listens="$listen_directives" '
    /^[[:space:]]*# APP_LISTEN_DIRECTIVES$/ {
        printf "%s", listens
        next
    }
    { print }
' /etc/nginx/http.d/default.conf > /tmp/default.conf
mv /tmp/default.conf /etc/nginx/http.d/default.conf

nginx -t
echo "Nginx configurado para escuchar en los puertos:${listen_ports}."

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

echo "Starting PHP-FPM..."
php-fpm -D

echo "Waiting for PHP-FPM to bind to 127.0.0.1:9000..."
attempt=1
max_attempts=15

until nc -z 127.0.0.1 9000 >/dev/null 2>&1; do
    if [ "$attempt" -ge "$max_attempts" ]; then
        echo "ERROR: PHP-FPM failed to start or bind to 127.0.0.1:9000 after $max_attempts attempts." >&2
        exit 1
    fi

    attempt=$((attempt + 1))
    sleep 1
done

echo "PHP-FPM is ready. Starting Nginx..."
exec "$@"
