<?php
// Conecta a la BD y actualiza el password directamente con TU PHP
$conn = new mysqli('localhost', 'root', '', 'finanzas_db');

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

$nuevoHash = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE email = 'admin@finanzas.com'");
$stmt->bind_param("s", $nuevoHash);

if ($stmt->execute()) {
    echo '<h2 style="color:green">✅ Contraseña actualizada correctamente</h2>';
    echo '<p>Hash generado: <code>' . $nuevoHash . '</code></p>';
    echo '<p><a href="index.php">→ Ir al login</a></p>';
} else {
    echo '<h2 style="color:red">❌ Error: ' . $stmt->error . '</h2>';
}

$stmt->close();
$conn->close();
?>