<?php
require_once '../config/db_connection.php';

class VenedorModel {
    private $conn;

    public function __construct() {
        global $conn; // Usamos la conexión global que viene de db_connection.php
        $this->conn = $conn;
    }

    // Obtener productos del vendedor por el ID de usuario
    public function getProductsByVenedor($venedorId) {
        $query = "SELECT * FROM producte WHERE usuari_id = :venedorId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':venedorId', $venedorId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
