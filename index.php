<?php
require_once 'config.php';
require_once 'classes/Login.php';

// Si ya está logueado, redirigir al dashboard
if (isLoggedIn()) {
    header('Location: pages/dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $login = new Login();
        if ($login->autenticar($email, $password)) {
            header('Location: pages/dashboard.php');
            exit();
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    } else {
        $error = 'Por favor completa todos los campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — FinanzasPRO</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="login-logo">
            <h1>Finanzas<span>PRO</span></h1>
            <p style="color:var(--text-muted);font-size:13px;margin-top:4px">Control de entradas y salidas</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" placeholder="correo@ejemplo.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">
                Iniciar sesión
            </button>
        </form>

        <p style="text-align:center;margin-top:20px;font-size:12px;color:var(--text-muted)">
            admin@finanzas.com &nbsp;/&nbsp; admin123
        </p>
    </div>
</div>
</body>
</html>
