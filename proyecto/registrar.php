<?php
require "verificar_sesion.php";
require "conexion.php";

$error = "";
$nombre = $descripcion = $categoria = "";
$precio = $stock = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)) {
        http_response_code(403);
        exit('Solicitud no valida.');
    }

    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = trim($_POST['precio']);
    $stock = trim($_POST['stock']);
    $categoria = trim($_POST['categoria']);

    if ($nombre === "" || $descripcion === "" || $precio === "" || $stock === "" || $categoria === "") {
        $error = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($precio) || $precio <= 0) {
        $error = "El precio debe ser un número mayor a 0.";
    } elseif (!ctype_digit($stock) || $stock < 0) {
        $error = "El stock debe ser un número entero mayor o igual a 0.";
    } else {
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, categoria, fecha_registro) VALUES (?, ?, ?, ?, ?, CURDATE())");
        $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $stock, $categoria);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Producto registrado correctamente.";
            header("Location: index.php");
            exit();
        } else {
            $error = "Ocurrió un error al registrar el producto.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar producto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="contenedor">
        <h1>Registrar producto</h1>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="registrar.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>

            <label>Descripción</label>
            <input type="text" name="descripcion" value="<?php echo htmlspecialchars($descripcion); ?>" required>

            <label>Precio</label>
            <input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($precio); ?>" required>

            <label>Stock</label>
            <input type="number" name="stock" value="<?php echo htmlspecialchars($stock); ?>" required>

            <label>Categoría</label>
            <input type="text" name="categoria" value="<?php echo htmlspecialchars($categoria); ?>" required>

            <br><br>
            <button type="submit" class="btn btn-exito">Guardar</button>
            <a href="index.php" class="btn btn-salir">Cancelar</a>
        </form>
    </div>
</body>
</html>
