<?php
// config.php - Configuración de base de datos y sesión

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Cambia por tu usuario MySQL
define('DB_PASS', '');           // Cambia por tu contraseña MySQL
define('DB_NAME', 'finanzas_db');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/');

session_start();

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}
