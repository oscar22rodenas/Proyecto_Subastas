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
    public function crearProducte($data, $userId) {
        // Datos del formulario
        $nom = $data['nom'];
        $descripcioCurta = $data['descripcio-curta'];
        $descripcioLlarga = $data['descripcio-llarga'];
        $preu = $data['preu'];
        $observacions = isset($data['observacions']) ? $data['observacions'] : ''; // Opcional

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

        // Asignar el valor del rol del usuario
        $rol = $_SESSION['rol'];

        return $this->productModel->insertProduct($nom, $descripcioCurta, $descripcioLlarga, $imatge, $preu, $observacions, $userId, $rol);
    }

    // Método para alternar "Me gusta"
    public function likeProduct($productId, $userId) {
        // Comprobar si el usuario ya ha dado "Me gusta" a este producto
        if ($this->productModel->hasLikedProduct($productId, $userId)) {
            // Si ya ha dado "Me gusta", eliminarlo
            $this->productModel->removeLike($productId, $userId);
        } else {
            // Si no ha dado "Me gusta", añadirlo
            $this->productModel->addLike($productId, $userId);
        }
    }

    // Método para obtener el número de "Me gusta" de un producto
    public function getLikesCount($productId) {
        return $this->productModel->getLikesCount($productId);
    }

    // Método para verificar si el usuario ha dado "Me gusta"
    public function hasLikedProduct($productId, $userId) {
        return $this->productModel->hasLikedProduct($productId, $userId);
    }

    // Método para obtener productos por usuario
    public function getProductsByUserId($userId) {
        return $this->productModel->getProductsByUserId($userId);
    }

    // Método para obtener todos los productos (para el subhastador)
    public function getAllProducts() {
        return $this->productModel->getAllProducts();
    }

    // Método para actualizar el estado del producto
    public function updateProductState($productId, $newState) {
        return $this->productModel->updateProductState($productId, $newState);
    }
}
?>
