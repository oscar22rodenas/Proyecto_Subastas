<?php
require_once '../models/ProductModel.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    // Método para obtener los productos y enviarlos a la vista
    public function getProducts() {
        return $this->productModel->getProducts();
    }

    // Método para crear un nuevo producto
    public function crearProducte($data) {
        // Datos del formulario
        $nom = $data['nom'];
        $descripcioCurta = $data['descripcio-curta'];
        $descripcioLlarga = $data['descripcio-llarga'];
        $imatge = $data['imatge']; // Asegúrate de que esta variable esté correctamente manejada para cargar el archivo
        $preu = $data['preu'];
        $observacions = isset($data['observacions']) ? $data['observacions'] : ''; // Opcional
        $usuariId = 1; // ID del usuario vendedor. Cambiar por la gestión de usuarios con sesión si es necesario.

        return $this->productModel->insertProduct($nom, $descripcioCurta, $descripcioLlarga, $imatge, $preu, $observacions, $usuariId);
    }
}
