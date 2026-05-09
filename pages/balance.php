<?php
require_once '../config.php';
requireLogin();
require_once '../classes/ReporteBalance.php';

$reporte    = new ReporteBalance($_SESSION['usuario_id']);
$entradas   = $reporte->getListaEntradas();
$salidas    = $reporte->getListaSalidas();
$totalE     = $reporte->getTotalEntradas();
$totalS     = $reporte->getTotalSalidas();
$balance    = $reporte->getBalance();
$datosPastel = $reporte->getDatosPastel();
$activePage = 'balance';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Balance — FinanzasPRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @media print {
            .sidebar, .topbar .btn, .no-print { display: none !important; }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body>
<div class="app-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div class="page-title">Reporte de <span>balance</span></div>
            <button onclick="exportarPDF()" class="btn btn-primary no-print">Exportar PDF</button>
        </div>

        <div id="reporte-contenido">
            <!-- Balance total -->
            <div class="balance-result">
                <div class="bal-label">Balance Mensual (Entradas − Salidas)</div>
                <div class="bal-value <?= $balance >= 0 ? 'positive' : 'negative' ?>">
                    <?= $balance < 0 ? '-' : '' ?>$<?= number_format(abs($balance), 2) ?>
                </div>
            </div>

            <!-- Tablas entradas y salidas -->
            <div class="balance-grid">
                <!-- Entradas -->
                <div class="card">
                    <div class="card-header" style="color:var(--accent)">Entradas</div>
                    <table>
                        <thead>
                            <tr><th>Tipo</th><th>Monto</th><th>Fecha</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entradas as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['tipo_entrada']) ?></td>
                                <td class="amount-in">$<?= number_format($e['monto'],2) ?></td>
                                <td><?= date('d/m/Y', strtotime($e['fecha'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr style="background:var(--bg3)">
                                <td><strong>TOTAL</strong></td>
                                <td class="amount-in"><strong>$<?= number_format($totalE,2) ?></strong></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Salidas -->
                <div class="card">
                    <div class="card-header" style="color:var(--danger)">Salidas</div>
                    <table>
                        <thead>
                            <tr><th>Tipo</th><th>Monto</th><th>Fecha</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($salidas as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['tipo_salida']) ?></td>
                                <td class="amount-out">$<?= number_format($s['monto'],2) ?></td>
                                <td><?= date('d/m/Y', strtotime($s['fecha'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr style="background:var(--bg3)">
                                <td><strong>TOTAL</strong></td>
                                <td class="amount-out"><strong>$<?= number_format($totalS,2) ?></strong></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Gráfico de pastel -->
            <div class="chart-card">
                <h3>Entradas vs Salidas</h3>
                <div style="max-width:320px;margin:0 auto">
                    <canvas id="pastelChart"></canvas>
                </div>
                <div style="display:flex;gap:24px;justify-content:center;margin-top:16px;font-size:13px">
                    <span style="color:var(--accent)">— Entradas: $<?= number_format($totalE,2) ?></span>
                    <span style="color:var(--danger)">— Salidas: $<?= number_format($totalS,2) ?></span>
                </div>
            </div>
        </div><!-- #reporte-contenido -->
    </main>
</div>

<script>
// Gráfico de pastel
const ctx = document.getElementById('pastelChart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Entradas', 'Salidas'],
        datasets: [{
            data: [<?= $datosPastel['entradas'] ?>, <?= $datosPastel['salidas'] ?>],
            backgroundColor: ['#4ade80', '#f87171'],
            borderColor: ['#161b27'],
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' $' + ctx.parsed.toFixed(2)
                }
            }
        }
    }
});

// Exportar PDF con html2canvas + jsPDF
async function exportarPDF() {
    const { jsPDF } = window.jspdf;
    const elemento  = document.getElementById('reporte-contenido');

    const canvas = await html2canvas(elemento, {
        scale: 2,
        backgroundColor: '#0f1117',
        useCORS: true
    });

    const imgData = canvas.toDataURL('image/png');
    const pdf     = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

    const pdfW  = pdf.internal.pageSize.getWidth();
    const pdfH  = (canvas.height * pdfW) / canvas.width;

    pdf.addImage(imgData, 'PNG', 0, 0, pdfW, pdfH);
    pdf.save('reporte-balance.pdf');
}
</script>
</body>
</html>
