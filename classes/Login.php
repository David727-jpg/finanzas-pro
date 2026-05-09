<?php
// classes/Login.php

require_once __DIR__ . '/Database.php';

class Login {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function autenticar($email, $password) {
        $email = $this->db->escape($email);
        $stmt = $this->db->prepare("SELECT id, nombre, email, password FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $usuario = $result->fetch_assoc();
            if (password_verify($password, $usuario['password'])) {
                $_SESSION['usuario_id']     = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_email']  = $usuario['email'];
                return true;
            }
        }
        return false;
    }

    public function logout() {
        session_destroy();
        header('Location: index.php');
        exit();
    }
}
