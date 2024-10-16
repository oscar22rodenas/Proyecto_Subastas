<?php
require_once '../models/SubastaModel.php';
class SubastaController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getProducts() {
        $stmt = $this->conn->prepare("SELECT * FROM productes");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para actualizar el estado del producto
    public function updateProductState($productId, $newState) {
        $stmt = $this->conn->prepare("UPDATE productes SET estat = :newState WHERE id_producte = :productId");
        $stmt->bindParam(':newState', $newState);
        $stmt->bindParam(':productId', $productId);
        $stmt->execute();
    }
}
?>