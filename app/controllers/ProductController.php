<?php
require_once 'ProductModel.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    // Método para obtener los productos y enviarlos a la vista
    public function getProducts() {
        return $this->productModel->getProducts();
    }
}
