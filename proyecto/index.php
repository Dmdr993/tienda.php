<?php
require "verificar_sesion.php";
require "conexion.php";

$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";

if ($buscar !== "") {
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE nombre LIKE ? ORDER BY id DESC");
    $like = "%" . $buscar . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de productos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="contenedor">
        <div class="barra-superior">
            <h1>Listado de productos</h1>
            <div>
                <span>Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                &nbsp;<a href="logout.php" class="btn btn-salir">Cerrar sesión</a>
            </div>
        </div>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="exito"><?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?></div>
        <?php endif; ?>

        <a href="registrar.php" class="btn btn-exito">+ Nuevo producto</a>

        <form method="GET" action="index.php" class="buscador" style="margin-top:15px;">
            <input type="text" name="buscar" placeholder="Buscar por nombre..." value="<?php echo htmlspecialchars($buscar); ?>">
            <button type="submit" class="btn btn-primario">Buscar</button>
            <?php if ($buscar !== ""): ?>
                <a href="index.php" class="btn btn-salir">Limpiar</a>
            <?php endif; ?>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Categoría</th>
                <th>Fecha registro</th>
                <th>Acciones</th>
            </tr>
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $fila['id']; ?></td>
                        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
                        <td>S/ <?php echo number_format($fila['precio'], 2); ?></td>
                        <td><?php echo $fila['stock']; ?></td>
                        <td><?php echo htmlspecialchars($fila['categoria']); ?></td>
                        <td><?php echo $fila['fecha_registro']; ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn btn-editar">Editar</a>
                            <form method="POST" action="eliminar.php" style="display:inline;"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                                <button type="submit" class="btn btn-eliminar">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No se encontraron productos.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
