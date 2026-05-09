<?php
// pages/partials/sidebar.php
// Recibe $activePage para marcar el ítem activo
$activePage = $activePage ?? '';
?>
<aside class="sidebar">
    <div class="sidebar-logo">
        <h2>FinanzasPRO</h2>
        <p>Panel de control</p>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Principal</div>
        <a href="dashboard.php" class="nav-item <?= $activePage==='dashboard'?'active':'' ?>">
            Dashboard
        </a>

        <div class="nav-label" style="margin-top:8px">Transacciones</div>
        <a href="registrar_entrada.php" class="nav-item <?= $activePage==='reg_entrada'?'active':'' ?>">
            Registrar entrada
        </a>
        <a href="registrar_salida.php" class="nav-item <?= $activePage==='reg_salida'?'active':'' ?>">
            Registrar salida
        </a>
        <a href="ver_entradas.php" class="nav-item <?= $activePage==='ver_entradas'?'active':'' ?>">
            Ver entradas
        </a>
        <a href="ver_salidas.php" class="nav-item <?= $activePage==='ver_salidas'?'active':'' ?>">
            Ver salidas
        </a>

        <div class="nav-label" style="margin-top:8px">Reportes</div>
        <a href="balance.php" class="nav-item <?= $activePage==='balance'?'active':'' ?>">
            Balance
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr($_SESSION['usuario_nombre'], 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></div>
                <div class="user-email"><?= htmlspecialchars($_SESSION['usuario_email']) ?></div>
            </div>
        </div>
        <a href="../logout.php" class="btn btn-secondary btn-sm" style="width:100%;justify-content:center;margin-top:8px">
            Cerrar sesión
        </a>
    </div>
</aside>
