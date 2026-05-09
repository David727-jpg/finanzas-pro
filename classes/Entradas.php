<?php
// classes/Entradas.php

require_once __DIR__ . '/Database.php';

class Entradas {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function registrar($usuarioId, $tipoEntrada, $monto, $fecha, $facturaRuta = null) {
        $stmt = $this->db->prepare(
            "INSERT INTO entradas (usuario_id, tipo_entrada, monto, fecha, factura_ruta) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("isdss", $usuarioId, $tipoEntrada, $monto, $fecha, $facturaRuta);
        return $stmt->execute();
    }

    public function obtenerPorUsuario($usuarioId) {
        $stmt = $this->db->prepare(
            "SELECT * FROM entradas WHERE usuario_id = ? ORDER BY fecha DESC"
        );
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerTotal($usuarioId) {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS total FROM entradas WHERE usuario_id = ?"
        );
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'];
    }

    public function subirFactura($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];

        if (!in_array($ext, $permitidos)) return null;

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        $nombreArchivo = 'entrada_' . uniqid() . '.' . $ext;
        $rutaCompleta  = UPLOAD_DIR . $nombreArchivo;

        if (move_uploaded_file($file['tmp_name'], $rutaCompleta)) {
            return UPLOAD_URL . $nombreArchivo;
        }
        return null;
    }
}
