<?php
// haisen hdp
$config = [
    'db_host' => getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: ''),
    'db_port' => getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: '3306'),
    'db_user' => getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: ''),
    'db_password' => getenv('DB_PASSWORD') ?: (getenv('MYSQLPASSWORD') ?: ''),
    'db_name' => getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: ''),
    'admin_user' => getenv('ADMIN_USER') ?: 'admin',
    'admin_password_hash' => getenv('ADMIN_PASSWORD_HASH') ?: '$2y$10$0m.74suci1X7c3FatuLeZuigtkIBoTDYxhaAYzNdBXufNDofCZrwe',
];

$localConfigPath = __DIR__ . '/config.local.php';

if (is_file($localConfigPath)) {
    $localConfig = require $localConfigPath;

    if (is_array($localConfig)) {
        $config = array_merge($config, $localConfig);
    }
}

return $config;
