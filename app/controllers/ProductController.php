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
        $preu = $data['preu'];
        $observacions = isset($data['observacions']) ? $data['observacions'] : ''; // Opcional
        $usuariId = 1; // ID del usuario vendedor. Cambiar por la gestión de usuarios con sesión si es necesario.

        // Manejo del archivo imagen
        if (isset($_FILES['imatge']) && $_FILES['imatge']['error'] === UPLOAD_ERR_OK) {
            $imatgeTmpPath = $_FILES['imatge']['tmp_name'];
            $imatgeNom = $_FILES['imatge']['name'];
            $imatgeTamany = $_FILES['imatge']['size'];
            $imatgeType = $_FILES['imatge']['type'];
            // Puedes realizar validación adicional aquí si es necesario
            $imatgeUploadPath = '../../vagrant_files/images/' . basename($imatgeNom);

            if (move_uploaded_file($imatgeTmpPath, $imatgeUploadPath)) {
                // Archivo subido exitosamente
                $imatge = $imatgeUploadPath;
            } else {
                // Manejar error de subida
                throw new Exception('Error al subir la imagen');
            }
        } else {
            // Manejar caso cuando no se proporciona una imagen o hay un error en la subida
            throw new Exception('Imagen no proporcionada o error en la subida');
        }

        return $this->productModel->insertProduct($nom, $descripcioCurta, $descripcioLlarga, $imatge, $preu, $observacions, $usuariId);
    }

}
