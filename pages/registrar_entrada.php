<?php
require_once '../config.php';
requireLogin();
require_once '../classes/Entradas.php';

$msg   = '';
$tipo  = 'success';
$entrada = new Entradas();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipoEntrada = trim($_POST['tipo_entrada'] ?? '');
    $monto       = floatval($_POST['monto'] ?? 0);
    $fecha       = trim($_POST['fecha'] ?? '');
    $facturaRuta = null;

    if ($tipoEntrada && $monto > 0 && $fecha) {
        if (!empty($_FILES['factura']['name'])) {
            $facturaRuta = $entrada->subirFactura($_FILES['factura']);
            if ($facturaRuta === null) {
                $msg  = 'Error: formato de imagen no permitido (jpg, png, gif, pdf).';
                $tipo = 'error';
            }
        }

        if ($msg === '') {
            if ($entrada->registrar($_SESSION['usuario_id'], $tipoEntrada, $monto, $fecha, $facturaRuta)) {
                $msg = 'Entrada registrada exitosamente.';
            } else {
                $msg  = 'Error al guardar la entrada. Intenta de nuevo.';
                $tipo = 'error';
            }
        }
    } else {
        $msg  = 'Por favor completa todos los campos requeridos.';
        $tipo = 'error';
    }
}

$activePage = 'reg_entrada';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Entrada — FinanzasPRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div class="page-title">Registrar <span>entrada</span></div>
        </div>

        <div class="form-card">
            <?php if ($msg): ?>
                <div class="alert alert-<?= $tipo ?>"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Tipo de entrada *</label>
                    <select name="tipo_entrada" required>
                        <option value="">— Selecciona un tipo —</option>
                        <option value="Sueldo">Sueldo</option>
                        <option value="Freelance">Freelance</option>
                        <option value="Cheque de sistema">Cheque de sistema</option>
                        <option value="Remesa">Remesa</option>
                        <option value="Inversión">Inversión</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Monto *</label>
                    <input type="number" name="monto" min="0.01" step="0.01"
                           placeholder="0.00" required>
                </div>

                <div class="form-group">
                    <label>Fecha *</label>
                    <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label>Factura (foto) — opcional</label>
                    <input type="file" name="factura" accept="image/*,.pdf">
                    <p style="font-size:11px;color:var(--text-muted);margin-top:6px">
                        Formatos permitidos: JPG, PNG, GIF, PDF
                    </p>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn-primary">Guardar entrada</button>
                    <a href="ver_entradas.php" class="btn btn-secondary">Ver entradas</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>
