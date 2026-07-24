<?php

return [
    'db_host' => 'servidor-mysql',
    'db_port' => 3306,
    'db_user' => 'usuario-mysql',
    'db_password' => 'contrasena-mysql',
    'db_name' => 'nombre-base-de-datos',
    'admin_user' => 'admin',
    // Genera el valor con: php -r "echo password_hash('TU_CLAVE', PASSWORD_DEFAULT), PHP_EOL;"
    'admin_password_hash' => '$2y$12$REEMPLAZA_ESTE_VALOR_POR_UN_HASH_REAL',
];
