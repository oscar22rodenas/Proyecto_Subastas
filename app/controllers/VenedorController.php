<?php
require_once '../models/VenedorModel.php';

class VenedorController {
    private $venedorModel;

    public function __construct() {
        $this->venedorModel = new VenedorModel();
    }

    // Método para obtener los productos del vendedor
    public function getProductsByVenedor($venedorId) {
        return $this->venedorModel->getProductsByVenedor($venedorId);
    }
}
