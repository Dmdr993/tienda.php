<?php

require __DIR__ . '/conexion.php';

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['status' => 'ok']);
