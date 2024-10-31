<?php
require_once '../models/ProductModel.php';

class ProductController
{
    private $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function getProducts()
    {
        return $this->productModel->getProducts();
    }

    public function getProductsByUser($userId)
    {
        return $this->productModel->getProductsByUserId($userId);
    }

    // Método para crear un nuevo producto
    public function crearProducte($data, $userId)
    {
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


    public function updateProductState($productId, $newState)
    {
        return $this->productModel->updateProductState($productId, $newState);
    }


    public function getSubhastadorByProductId($productId)
    {
        return $this->productModel->getSubhastadorByProductId($productId);
    }

    public function hasLikedProduct($productId, $userId = null)
    {
        return $this->productModel->hasLikedProduct($productId, $userId, $userId ? null : session_id());
    }

    public function likeProduct($productId, $userId = null)
    {
        if ($this->hasLikedProduct($productId, $userId)) {
            $this->productModel->removeLike($productId, $userId, $userId ? null : session_id());
        } else {
            $this->productModel->addLike($productId, $userId, $userId ? null : session_id());
        }
    }

    public function getLikesCount($productId)
    {
        return $this->productModel->getLikesCount($productId);
    }

    public function getProductsPaginated($limit, $offset)
    {
        return $this->productModel->getProductsPaginated($limit, $offset);
    }

    public function getTotalProducts()
    {
        return $this->productModel->getTotalProducts();
    }
}
