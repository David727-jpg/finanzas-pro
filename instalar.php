<?php
// instalar.php - Instalador automático de FinanzasPRO
// Coloca este archivo en C:\xampp\htdocs\finanzas\ y abre http://localhost/finanzas/instalar.php

$step    = isset($_POST['step']) ? (int)$_POST['step'] : 0;
$mensaje = '';
$error   = '';

// ── Paso 2: Crear BD y tablas ──────────────────────────────────────────────
if ($step === 1) {
    $host = trim($_POST['db_host'] ?? 'localhost');
    $user = trim($_POST['db_user'] ?? 'root');
    $pass = trim($_POST['db_pass'] ?? '');

    $conn = @new mysqli($host, $user, $pass);

    if ($conn->connect_error) {
        $error = 'No se pudo conectar a MySQL: ' . $conn->connect_error;
        $step  = 0;
    } else {
        $sqls = [
            "CREATE DATABASE IF NOT EXISTS finanzas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
            "USE finanzas_db",
            "CREATE TABLE IF NOT EXISTS usuarios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS entradas (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NOT NULL,
                tipo_entrada VARCHAR(100) NOT NULL,
                monto DECIMAL(10,2) NOT NULL,
                fecha DATE NOT NULL,
                factura_ruta VARCHAR(255) DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
            )",
            "CREATE TABLE IF NOT EXISTS salidas (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NOT NULL,
                tipo_salida VARCHAR(100) NOT NULL,
                monto DECIMAL(10,2) NOT NULL,
                fecha DATE NOT NULL,
                factura_ruta VARCHAR(255) DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
            )",
        ];

        $ok = true;
        foreach ($sqls as $sql) {
            if (!$conn->query($sql)) {
                $error = 'Error SQL: ' . $conn->error . '<br><code>' . htmlspecialchars($sql) . '</code>';
                $ok    = false;
                break;
            }
        }

        if ($ok) {
            // Insertar usuario admin
            $hash = password_hash('admin123', PASSWORD_DEFAULT);
            $conn->select_db('finanzas_db');
            $stmt = $conn->prepare("INSERT IGNORE INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $nombre = 'Administrador';
            $email  = 'admin@finanzas.com';
            $stmt->bind_param("sss", $nombre, $email, $hash);
            $stmt->execute();

            // Actualizar config.php con los datos correctos
            $configContent = <<<PHP
<?php
define('DB_HOST', '{$host}');
define('DB_USER', '{$user}');
define('DB_PASS', '{$pass}');
define('DB_NAME', 'finanzas_db');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/');

session_start();

function isLoggedIn() {
    return isset(\$_SESSION['usuario_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}
PHP;
            file_put_contents(__DIR__ . '/config.php', $configContent);

            // Crear carpeta uploads si no existe
            if (!is_dir(__DIR__ . '/uploads')) {
                mkdir(__DIR__ . '/uploads', 0755, true);
            }

            $step = 2;
        }
        $conn->close();
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instalador — FinanzasPRO</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap');
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Sora', sans-serif;
            background: #0f1117;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #161b27;
            border: 1px solid #2a3347;
            border-radius: 20px;
            padding: 40px;
            width: 460px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }
        .logo { text-align:center; margin-bottom:28px; }
        .logo .ico { font-size:44px; display:block; margin-bottom:10px; }
        .logo h1 { font-size:22px; font-weight:700; }
        .logo h1 span { color:#4ade80; }
        .logo p { font-size:12px; color:#94a3b8; margin-top:4px; }

        .steps {
            display:flex; gap:6px; margin-bottom:28px;
        }
        .step-dot {
            flex:1; height:4px; border-radius:4px;
            background:#2a3347;
        }
        .step-dot.done { background:#4ade80; }
        .step-dot.active { background:#22d3ee; }

        label {
            display:block; font-size:11px; font-weight:600;
            text-transform:uppercase; letter-spacing:.8px;
            color:#94a3b8; margin-bottom:6px;
        }
        input {
            width:100%; background:#1e2535; border:1px solid #2a3347;
            border-radius:8px; padding:11px 14px; color:#e2e8f0;
            font-family:'Sora',sans-serif; font-size:14px; outline:none;
            margin-bottom:16px; transition:border-color .15s;
        }
        input:focus { border-color:#4ade80; }

        .btn {
            width:100%; padding:13px; background:#4ade80; color:#0f1117;
            border:none; border-radius:8px; font-family:'Sora',sans-serif;
            font-size:14px; font-weight:700; cursor:pointer;
            transition:background .15s; margin-top:4px;
        }
        .btn:hover { background:#86efac; }

        .alert-error {
            background:rgba(248,113,113,.1); border:1px solid rgba(248,113,113,.3);
            color:#f87171; border-radius:8px; padding:12px 14px;
            font-size:13px; margin-bottom:18px;
        }
        .alert-success {
            background:rgba(74,222,128,.1); border:1px solid rgba(74,222,128,.3);
            color:#4ade80; border-radius:8px; padding:12px 14px;
            font-size:13px; margin-bottom:18px;
        }

        .check-list { list-style:none; margin:16px 0 24px; }
        .check-list li {
            display:flex; align-items:center; gap:10px;
            padding:8px 0; border-bottom:1px solid #2a3347;
            font-size:13px;
        }
        .check-list li:last-child { border:none; }
        .check-list .ico { font-size:16px; }

        .creds {
            background:#1e2535; border:1px solid #2a3347;
            border-radius:10px; padding:16px; margin:16px 0;
            font-size:13px;
        }
        .creds p { margin-bottom:6px; color:#94a3b8; }
        .creds strong { color:#4ade80; }

        .link-btn {
            display:block; text-align:center; padding:13px;
            background:#4ade80; color:#0f1117; border-radius:8px;
            font-weight:700; font-size:14px; text-decoration:none;
            transition:background .15s; margin-top:8px;
        }
        .link-btn:hover { background:#86efac; }

        .hint { font-size:11px; color:#64748b; margin-top:-10px; margin-bottom:14px; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <span class="ico">💰</span>
        <h1>Finanzas<span>PRO</span></h1>
        <p>Instalador automático</p>
    </div>

    <!-- Indicador de pasos -->
    <div class="steps">
        <div class="step-dot <?= $step==0?'active':'done' ?>"></div>
        <div class="step-dot <?= $step==1?'active':($step>1?'done':'') ?>"></div>
        <div class="step-dot <?= $step==2?'active':'' ?>"></div>
    </div>

    <?php if ($step === 0): ?>
        <!-- PASO 1: Datos de conexión -->
        <h2 style="font-size:16px;margin-bottom:6px">Paso 1 — Conectar a MySQL</h2>
        <p style="font-size:12px;color:#94a3b8;margin-bottom:20px">
            Ingresa los datos de tu MySQL de XAMPP. Normalmente el usuario es <code style="color:#4ade80">root</code> y la contraseña está vacía.
        </p>

        <?php if ($error): ?>
            <div class="alert-error">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="step" value="1">

            <label>Host</label>
            <input type="text" name="db_host" value="localhost" required>

            <label>Usuario MySQL</label>
            <input type="text" name="db_user" value="root" required>

            <label>Contraseña MySQL</label>
            <input type="password" name="db_pass" value="" placeholder="(dejar vacío si no tiene)">
            <p class="hint">En XAMPP normalmente no hay contraseña.</p>

            <button type="submit" class="btn">Instalar →</button>
        </form>

    <?php elseif ($step === 2): ?>
        <!-- PASO 3: Éxito -->
        <h2 style="font-size:16px;margin-bottom:16px">✅ ¡Instalación completada!</h2>

        <ul class="check-list">
            <li><span class="ico">✅</span> Base de datos <strong>finanzas_db</strong> creada</li>
            <li><span class="ico">✅</span> Tablas <strong>usuarios, entradas, salidas</strong> creadas</li>
            <li><span class="ico">✅</span> Usuario administrador creado</li>
            <li><span class="ico">✅</span> Archivo <strong>config.php</strong> actualizado</li>
            <li><span class="ico">✅</span> Carpeta <strong>uploads/</strong> lista</li>
        </ul>

        <div class="creds">
            <p>Credenciales de acceso:</p>
            <strong>📧 admin@finanzas.com</strong><br>
            <strong>🔑 admin123</strong>
        </div>

        <a href="index.php" class="link-btn">Ir al Login →</a>

        <p style="font-size:11px;color:#64748b;text-align:center;margin-top:12px">
            ⚠️ Por seguridad, elimina el archivo <code>instalar.php</code> después de usar.
        </p>
    <?php endif; ?>
</div>
</body>
</html>
