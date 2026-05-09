<?php
require_once '../config.php';
requireLogin();
require_once '../classes/Entradas.php';

$entrada    = new Entradas();
$listaEntradas = $entrada->obtenerPorUsuario($_SESSION['usuario_id']);
$total      = $entrada->obtenerTotal($_SESSION['usuario_id']);
$activePage = 'ver_entradas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Entradas — FinanzasPRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div class="page-title">Ver <span>entradas</span></div>
            <a href="registrar_entrada.php" class="btn btn-primary">Nueva entrada</a>
        </div>

        <!-- Total -->
        <div class="stat-grid" style="grid-template-columns:1fr 1fr 1fr;margin-bottom:24px">
            <div class="stat-card green">
                <div class="label">Total ingresos</div>
                <div class="value">$<?= number_format($total, 2) ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Número de registros</div>
                <div class="value" style="color:var(--text)"><?= count($listaEntradas) ?></div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card">
            <div class="card-header">
                <span>Historial de entradas</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tipo</th>
                            <th>Monto</th>
                            <th>Fecha</th>
                            <th>Factura</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($listaEntradas)): ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px">
                                No hay entradas registradas aún.
                            </td></tr>
                        <?php else: ?>
                            <?php foreach ($listaEntradas as $i => $e): ?>
                            <tr>
                                <td style="color:var(--text-muted)"><?= $i+1 ?></td>
                                <td><span class="badge"><?= htmlspecialchars($e['tipo_entrada']) ?></span></td>
                                <td class="amount-in">$<?= number_format($e['monto'], 2) ?></td>
                                <td><?= date('d/m/Y', strtotime($e['fecha'])) ?></td>
                                <td>
                                    <?php if ($e['factura_ruta']): ?>
                                        <?php $ext = strtolower(pathinfo($e['factura_ruta'], PATHINFO_EXTENSION)); ?>
                                        <?php if ($ext === 'pdf'): ?>
                                            <a href="../<?= htmlspecialchars($e['factura_ruta']) ?>"
                                               target="_blank" class="btn btn-secondary btn-sm">📄 PDF</a>
                                        <?php else: ?>
                                            <img src="../<?= htmlspecialchars($e['factura_ruta']) ?>"
                                                 class="factura-thumb"
                                                 onclick="openModal('../<?= htmlspecialchars($e['factura_ruta']) ?>')"
                                                 alt="Factura">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:12px">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal imagen -->
<div class="modal-overlay" id="imgModal" onclick="closeModal()">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <img src="" class="modal-img" id="modalImg" onclick="event.stopPropagation()">
</div>

<script>
function openModal(src) {
    document.getElementById('modalImg').src = src;
    document.getElementById('imgModal').classList.add('open');
}
function closeModal() {
    document.getElementById('imgModal').classList.remove('open');
}
document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });
</script>
</body>
</html>
