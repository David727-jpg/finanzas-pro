<?php
// classes/ReporteBalance.php

require_once __DIR__ . '/Entradas.php';
require_once __DIR__ . '/Salidas.php';

class ReporteBalance {
    private $entradas;
    private $salidas;
    private $usuarioId;

    public function __construct($usuarioId) {
        $this->usuarioId = $usuarioId;
        $this->entradas  = new Entradas();
        $this->salidas   = new Salidas();
    }

    public function getTotalEntradas() {
        return $this->entradas->obtenerTotal($this->usuarioId);
    }

    public function getTotalSalidas() {
        return $this->salidas->obtenerTotal($this->usuarioId);
    }

    public function getBalance() {
        return $this->getTotalEntradas() - $this->getTotalSalidas();
    }

    public function getListaEntradas() {
        return $this->entradas->obtenerPorUsuario($this->usuarioId);
    }

    public function getListaSalidas() {
        return $this->salidas->obtenerPorUsuario($this->usuarioId);
    }

    public function getDatosPastel() {
        return [
            'entradas' => (float)$this->getTotalEntradas(),
            'salidas'  => (float)$this->getTotalSalidas()
        ];
    }
}
