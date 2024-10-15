<?php
require_once '../models/SubastaModel.php';

class SubastaController {
    private $subastaModel;

    public function __construct() {
        $this->subastaModel = new SubastaModel();
    }

    // Método para obtener los productos y pasarlos a la vista
    public function getProducts() {
        return $this->subastaModel->getProducts();
    }
}
