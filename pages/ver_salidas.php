<?php
require_once '../config.php';
requireLogin();
require_once '../classes/Salidas.php';

$salida    = new Salidas();
$listaSalidas = $salida->obtenerPorUsuario($_SESSION['usuario_id']);
$total     = $salida->obtenerTotal($_SESSION['usuario_id']);
$activePage = 'ver_salidas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Salidas — FinanzasPRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div class="page-title">Ver <span>salidas</span></div>
            <a href="registrar_salida.php" class="btn btn-danger">Nueva salida</a>
        </div>

        <div class="stat-grid" style="grid-template-columns:1fr 1fr 1fr;margin-bottom:24px">
            <div class="stat-card red">
                <div class="label">Total egresos</div>
                <div class="value">$<?= number_format($total, 2) ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Número de registros</div>
                <div class="value" style="color:var(--text)"><?= count($listaSalidas) ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span>Historial de salidas</span>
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
                        <?php if (empty($listaSalidas)): ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px">
                                No hay salidas registradas aún.
                            </td></tr>
                        <?php else: ?>
                            <?php foreach ($listaSalidas as $i => $s): ?>
                            <tr>
                                <td style="color:var(--text-muted)"><?= $i+1 ?></td>
                                <td><span class="badge"><?= htmlspecialchars($s['tipo_salida']) ?></span></td>
                                <td class="amount-out">$<?= number_format($s['monto'], 2) ?></td>
                                <td><?= date('d/m/Y', strtotime($s['fecha'])) ?></td>
                                <td>
                                    <?php if ($s['factura_ruta']): ?>
                                        <?php $ext = strtolower(pathinfo($s['factura_ruta'], PATHINFO_EXTENSION)); ?>
                                        <?php if ($ext === 'pdf'): ?>
                                            <a href="../<?= htmlspecialchars($s['factura_ruta']) ?>"
                                               target="_blank" class="btn btn-secondary btn-sm">📄 PDF</a>
                                        <?php else: ?>
                                            <img src="../<?= htmlspecialchars($s['factura_ruta']) ?>"
                                                 class="factura-thumb"
                                                 onclick="openModal('../<?= htmlspecialchars($s['factura_ruta']) ?>')"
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
