<?php

$config = require __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_OFF);

foreach (['db_host', 'db_user', 'db_password', 'db_name'] as $requiredKey) {
    if (empty($config[$requiredKey])) {
        http_response_code(500);
        exit('La aplicacion no esta configurada.');
    }
}

$conexion = new mysqli(
    $config['db_host'],
    $config['db_user'],
    $config['db_password'],
    $config['db_name'],
    (int) ($config['db_port'] ?? 3306)
);

if ($conexion->connect_error) {
    error_log('Error de conexion MySQL: ' . $conexion->connect_error);
    http_response_code(500);
    exit('No se pudo conectar con la base de datos.');
}

$conexion->set_charset('utf8mb4');
