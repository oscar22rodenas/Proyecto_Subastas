<?php
require_once 'db_connection.php';  // Reutilizando tu archivo de conexión

class ProductModel {
    private $conn;

    public function __construct() {
        global $conn; // Usamos la conexión global que viene de db_connection.php
        $this->conn = $conn;
    }

    // Obtener todos los productos
    public function getProducts() {
        $query = "SELECT * FROM producte";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
