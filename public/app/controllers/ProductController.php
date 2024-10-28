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

    public function hasLikedProduct($productId, $userId) {
        return $this->productModel->hasLikedProduct($productId, $userId);
    }

    public function addLike($productId, $userId) {
        return $this->productModel->addLike($productId, $userId);
    }

    public function getLikesCount($productId) {
        return $this->productModel->getLikesCount($productId);
    }

    public function removeLike($productId, $userId) {
        return $this->productModel->removeLike($productId, $userId);
    }
}