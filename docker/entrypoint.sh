#!/bin/sh
set -eu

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
