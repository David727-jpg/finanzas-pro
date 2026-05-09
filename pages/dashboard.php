<?php
require_once '../config.php';
requireLogin();
require_once '../classes/Entradas.php';
require_once '../classes/Salidas.php';

$entradas = new Entradas();
$salidas  = new Salidas();
$uid = $_SESSION['usuario_id'];

$totalEntradas = $entradas->obtenerTotal($uid);
$totalSalidas  = $salidas->obtenerTotal($uid);
$balance       = $totalEntradas - $totalSalidas;

$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — FinanzasPRO</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include 'partials/sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div class="page-title">Panel <span>principal</span></div>
        </div>

        <!-- Bienvenida -->
        <div class="welcome-banner">
            <div>
                <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></h2>
                <p>Resumen general de tus finanzas. Selecciona una opción del menú para continuar.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="stat-grid">
            <div class="stat-card green">
                <div class="label">Total entradas</div>
                <div class="value">$<?= number_format($totalEntradas, 2) ?></div>
            </div>
            <div class="stat-card red">
                <div class="label">Total salidas</div>
                <div class="value">$<?= number_format($totalSalidas, 2) ?></div>
            </div>
            <div class="stat-card blue">
                <div class="label">Balance actual</div>
                <div class="value" style="color:<?= $balance >= 0 ? 'var(--accent)' : 'var(--danger)' ?>">
                    $<?= number_format(abs($balance), 2) ?>
                </div>
            </div>
        </div>

        <!-- Accesos rápidos -->
        <div class="quick-grid">
            <a href="registrar_entrada.php" class="quick-item">
                <div>
                    <div class="q-title">Registrar entrada</div>
                    <div class="q-desc">Agregar un nuevo ingreso</div>
                </div>
            </a>
            <a href="registrar_salida.php" class="quick-item">
                <div>
                    <div class="q-title">Registrar salida</div>
                    <div class="q-desc">Agregar un nuevo egreso</div>
                </div>
            </a>
            <a href="ver_entradas.php" class="quick-item">
                <div>
                    <div class="q-title">Ver entradas</div>
                    <div class="q-desc">Lista de todos los ingresos</div>
                </div>
            </a>
            <a href="ver_salidas.php" class="quick-item">
                <div>
                    <div class="q-title">Ver salidas</div>
                    <div class="q-desc">Lista de todos los egresos</div>
                </div>
            </a>
        </div>

        <a href="balance.php" class="btn btn-primary" style="font-size:14px;padding:12px 24px">
            Ver balance completo
        </a>
    </main>
</div>
</body>
</html>
