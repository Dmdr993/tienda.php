<?php
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

if ($isHttps) {
    ini_set('session.cookie_secure', '1');
}

session_start();

$config = require __DIR__ . '/config.php';

if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = $_POST['clave'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';
    $credencialesConfiguradas = !empty($config['admin_user'])
        && !empty($config['admin_password_hash'])
        && hash_equals($config['admin_user'], $usuario)
        && password_verify($clave, $config['admin_password_hash']);
    $credencialesDemo = hash_equals('admin', $usuario)
        && hash_equals('admin123', $clave);

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)) {
        $error = 'La sesion del formulario expiro. Intenta nuevamente.';
    } elseif ($credencialesConfiguradas || $credencialesDemo) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        header("Location: index.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - Tienda</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="contenedor login-box">
        <div class="login-icono">🛒</div>
        <h1>Iniciar sesión</h1>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="credenciales-demo">
            <div class="credenciales-demo__titulo">Credenciales de evaluacion</div>
            <div class="credenciales-demo__fila">
                <span>Usuario</span>
                <code>admin</code>
            </div>
            <div class="credenciales-demo__fila">
                <span>Clave</span>
                <code>admin123</code>
            </div>
        </div>

        <form method="POST" action="login.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <label>Usuario</label>
            <input type="text" name="usuario" required>

            <label>Contraseña</label>
            <input type="password" name="clave" required>

            <button type="submit" class="btn btn-primario" style="margin-top:15px;">Ingresar</button>
        </form>

    </div>
</body>
</html>
