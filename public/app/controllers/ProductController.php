<?php
require_once '../models/ProductModel.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    public function getProducts() {
        return $this->productModel->getProducts();
    }

    public function getProductsByUser($userId) {
        return $this->productModel->getProductsByUserId($userId);
    }

    public function insertProduct($nom, $descripcioCurta, $descripcioLlarga, $imatge, $preu, $observacions, $usuariId) {
        return $this->productModel->insertProduct($nom, $descripcioCurta, $descripcioLlarga, $imatge, $preu, $observacions, $usuariId);
    }

    public function updateProductState($productId, $newState) {
        return $this->productModel->updateProductState($productId, $newState);
    }

    public function getSubhastadorByProductId($productId) {
        return $this->productModel->getSubhastadorByProductId($productId);
    }

    public function hasLikedProduct($productId, $userId = null) {
        return $this->productModel->hasLikedProduct($productId, $userId, $userId ? null : session_id());
    }

    public function likeProduct($productId, $userId = null) {
        if ($this->hasLikedProduct($productId, $userId)) {
            $this->productModel->removeLike($productId, $userId, $userId ? null : session_id());
        } else {
            $this->productModel->addLike($productId, $userId, $userId ? null : session_id());
        }
    }

    public function getLikesCount($productId) {
        return $this->productModel->getLikesCount($productId);
    }

    public function getProductsPaginated($limit, $offset) {
        return $this->productModel->getProductsPaginated($limit, $offset);
    }

    public function getAllProducts() {
        return $this->productModel->getAllProducts(); // Asegúrate de que este método exista en ProductModel
    }

    public function getTotalProducts() {
        return $this->productModel->getTotalProducts(); // Agregado este método
    }
}
?>
