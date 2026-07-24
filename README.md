# Tienda PHP

Aplicacion CRUD de productos construida con PHP 8 y MySQL.

## Configuracion

1. Copia `proyecto/config.local.example.php` como `proyecto/config.local.php`.
2. Completa los datos de MySQL.
3. Genera un hash para la contrasena administrativa:

   ```sh
   php -r "echo password_hash('TU_CLAVE_SEGURA', PASSWORD_DEFAULT), PHP_EOL;"
   ```

4. Pega el resultado en `admin_password_hash`.
5. Importa `sql/db_tienda2.sql` en la base de datos.
6. Configura el directorio publico del servidor para que apunte a `proyecto/`.

Tambien se pueden usar las variables `DB_HOST`, `DB_USER`, `DB_PASSWORD`,
`DB_NAME`, `ADMIN_USER` y `ADMIN_PASSWORD_HASH`.

## Produccion en Railway

El repositorio incluye un `Dockerfile` y `railway.json`. El contenedor usa
Nginx y PHP-FPM, escucha automaticamente el puerto asignado por Railway y
expone `/health.php` para la verificacion de salud.

Crea un servicio MySQL y un servicio desde este repositorio. En el servicio
web, referencia las variables `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`,
`MYSQLPASSWORD` y `MYSQLDATABASE` del servicio MySQL. Configura tambien
`ADMIN_USER` y `ADMIN_PASSWORD_HASH`.

El contenedor crea la tabla y carga productos iniciales solo cuando la tabla
esta vacia.
