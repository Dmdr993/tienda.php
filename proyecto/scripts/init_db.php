<?php

$config = require dirname(__DIR__) . '/config.php';

mysqli_report(MYSQLI_REPORT_OFF);

foreach (['db_host', 'db_user', 'db_password', 'db_name'] as $requiredKey) {
    if (empty($config[$requiredKey])) {
        fwrite(STDERR, "Falta la configuracion: {$requiredKey}\n");
        exit(1);
    }
}

$conexion = @new mysqli(
    $config['db_host'],
    $config['db_user'],
    $config['db_password'],
    $config['db_name'],
    (int) ($config['db_port'] ?? 3306)
);

if ($conexion->connect_errno) {
    fwrite(STDERR, "MySQL no disponible: {$conexion->connect_error}\n");
    exit(1);
}

$conexion->set_charset('utf8mb4');

$createTable = <<<'SQL'
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    fecha_registro DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;

if (!$conexion->query($createTable)) {
    fwrite(STDERR, "No se pudo crear la tabla productos: {$conexion->error}\n");
    exit(1);
}

$result = $conexion->query('SELECT COUNT(*) AS total FROM productos');
$total = (int) $result->fetch_assoc()['total'];

if ($total === 0) {
    $productos = [
        ['Laptop HP 15', 'Laptop 8GB RAM, 512GB SSD', 2499.90, 10, 'Tecnologia'],
        ['Mouse Logitech', 'Mouse inalambrico M170', 39.90, 50, 'Accesorios'],
        ['Teclado Mecanico', 'Teclado mecanico RGB', 129.90, 20, 'Accesorios'],
        ['Monitor Samsung 24"', 'Monitor Full HD 75Hz', 599.90, 15, 'Tecnologia'],
        ['Audifonos Sony WH-CH510', 'Audifonos inalambricos Bluetooth', 149.90, 30, 'Accesorios'],
    ];

    $stmt = $conexion->prepare(
        'INSERT INTO productos (nombre, descripcion, precio, stock, categoria, fecha_registro)
         VALUES (?, ?, ?, ?, ?, CURDATE())'
    );

    foreach ($productos as [$nombre, $descripcion, $precio, $stock, $categoria]) {
        $stmt->bind_param('ssdis', $nombre, $descripcion, $precio, $stock, $categoria);

        if (!$stmt->execute()) {
            fwrite(STDERR, "No se pudo insertar un producto inicial: {$stmt->error}\n");
            exit(1);
        }
    }
}

echo "Base de datos preparada.\n";
