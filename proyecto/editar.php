<?php
require "verificar_sesion.php";
require "conexion.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];
$error = "";

$stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$producto = $stmt->get_result()->fetch_assoc();

if (!$producto) {
    header("Location: index.php");
    exit();
}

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
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, categoria=? WHERE id=?");
        $stmt->bind_param("ssdisi", $nombre, $descripcion, $precio, $stock, $categoria, $id);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Producto actualizado correctamente.";
            header("Location: index.php");
            exit();
        } else {
            $error = "Ocurrió un error al actualizar el producto.";
        }
    }

    $producto['nombre'] = $nombre;
    $producto['descripcion'] = $descripcion;
    $producto['precio'] = $precio;
    $producto['stock'] = $stock;
    $producto['categoria'] = $categoria;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="contenedor">
        <h1>Editar producto</h1>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="editar.php?id=<?php echo $id; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>

            <label>Descripción</label>
            <input type="text" name="descripcion" value="<?php echo htmlspecialchars($producto['descripcion']); ?>" required>

            <label>Precio</label>
            <input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>

            <label>Stock</label>
            <input type="number" name="stock" value="<?php echo htmlspecialchars($producto['stock']); ?>" required>

            <label>Categoría</label>
            <input type="text" name="categoria" value="<?php echo htmlspecialchars($producto['categoria']); ?>" required>

            <br><br>
            <button type="submit" class="btn btn-editar">Actualizar</button>
            <a href="index.php" class="btn btn-salir">Cancelar</a>
        </form>
    </div>
</body>
</html>
