<?php
require_once __DIR__ . '/../models/VenedorModel.php';

class VenedorController {
    private $venedorModel;

    public function __construct() {
        $this->venedorModel = new VenedorModel();
    }

    // Método para obtener los productos del vendedor
    public function getProductsByVenedor($venedorId) {
        return $this->venedorModel->getProductsByVenedor($venedorId);
    }

    // Método para obtener los mensajes de los productos del vendedor
    public function getMessagesByVendedor($vendedorId) {
        return $this->venedorModel->getMessagesByVenedor($vendedorId);
    }
}