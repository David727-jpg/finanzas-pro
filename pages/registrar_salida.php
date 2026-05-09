<?php
require_once '../config.php';
requireLogin();
require_once '../classes/Salidas.php';

$msg    = '';
$tipo   = 'success';
$salida = new Salidas();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipoSalida  = trim($_POST['tipo_salida'] ?? '');
    $monto       = floatval($_POST['monto'] ?? 0);
    $fecha       = trim($_POST['fecha'] ?? '');
    $facturaRuta = null;

    if ($tipoSalida && $monto > 0 && $fecha) {
        if (!empty($_FILES['factura']['name'])) {
            $facturaRuta = $salida->subirFactura($_FILES['factura']);
            if ($facturaRuta === null) {
                $msg  = 'Error: formato de imagen no permitido (jpg, png, gif, pdf).';
                $tipo = 'error';
            }
        }

        if ($msg === '') {
            if ($salida->registrar($_SESSION['usuario_id'], $tipoSalida, $monto, $fecha, $facturaRuta)) {
                $msg = 'Salida registrada exitosamente.';
            } else {
                $msg  = 'Error al guardar la salida. Intenta de nuevo.';
                $tipo = 'error';
            }
        }
    } else {
        $msg  = 'Por favor completa todos los campos requeridos.';
        $tipo = 'error';
    }
}

$activePage = 'reg_salida';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Salida — FinanzasPRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div class="page-title">Registrar <span>salida</span></div>
        </div>

        <div class="form-card">
            <?php if ($msg): ?>
                <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Tipo de salida *</label>
                    <select name="tipo_salida" required>
                        <option value="">— Selecciona un tipo —</option>
                        <option value="Luz">Luz</option>
                        <option value="Agua">Agua</option>
                        <option value="Gas">Gas</option>
                        <option value="Ropa">Ropa</option>
                        <option value="Comida">Comida</option>
                        <option value="Casa / Renta">Casa / Renta</option>
                        <option value="Transporte">Transporte</option>
                        <option value="Salud">Salud</option>
                        <option value="Educación">Educación</option>
                        <option value="Entretenimiento">Entretenimiento</option>
                        <option value="Otras">Otras</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Monto de salida *</label>
                    <input type="number" name="monto" min="0.01" step="0.01"
                           placeholder="0.00" required>
                </div>

                <div class="form-group">
                    <label>Fecha de salida *</label>
                    <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label>Factura de salida — opcional</label>
                    <input type="file" name="factura" accept="image/*,.pdf">
                    <p style="font-size:11px;color:var(--text-muted);margin-top:6px">
                        Formatos permitidos: JPG, PNG, GIF, PDF
                    </p>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn-danger">Guardar salida</button>
                    <a href="ver_salidas.php" class="btn btn-secondary">Ver salidas</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>
