<?php
require "verificar_sesion.php";
require "conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo no permitido.');
}

$csrfToken = $_POST['csrf_token'] ?? '';

if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)) {
    http_response_code(403);
    exit('Solicitud no valida.');
}

if (isset($_POST['id']) && ctype_digit($_POST['id'])) {
    $id = (int) $_POST['id'];

    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Producto eliminado correctamente.";
    }
}

header("Location: index.php");
exit();
