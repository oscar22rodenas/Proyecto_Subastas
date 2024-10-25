<?php
require_once '../config/db_connection.php';  // Reutilizando tu archivo de conexión

class ProductModel {
    private $conn;

    public function __construct() {
        global $conn; // Usamos la conexión global que viene de db_connection.php
        $this->conn = $conn;
    }

    // Obtener todos los productos validados
    public function getProducts() {
        $query = "SELECT * FROM producte WHERE estat = 'validat'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para insertar un nuevo producto
    public function insertProduct($nom, $descripcioCurta, $descripcioLlarga, $imatge, $preu, $observacions, $usuariId) {
        $query = "INSERT INTO producte (nom, descripcio_curta, descripcio_llarga, foto, preu, estat, observacio_subhastador, usuari_id, rol_usuari) 
                  VALUES (:nom, :descripcioCurta, :descripcioLlarga, :imatge, :preu, 'pendent', :observacions, :usuariId, 'venedor')";
        $stmt = $this->conn->prepare($query);

        // Asignar los parámetros
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':descripcioCurta', $descripcioCurta);
        $stmt->bindParam(':descripcioLlarga', $descripcioLlarga);
        $stmt->bindParam(':imatge', $imatge);
        $stmt->bindParam(':preu', $preu);
        $stmt->bindParam(':observacions', $observacions);
        $stmt->bindParam(':usuariId', $usuariId);

        return $stmt->execute();
    }
        public function hasLikedProduct($productId, $userId) {
        $query = "SELECT * FROM likes_producte WHERE producte_id = :product_id AND usuari_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // Añadir "Me gusta" de un usuario a un producto
    public function addLike($productId, $userId) {
        $query = "INSERT INTO likes_producte (producte_id, usuari_id) VALUES (:product_id, :user_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
    }

    // Contar el número de "Me gusta" de un producto
    public function getLikesCount($productId) {
        $query = "SELECT COUNT(*) as total_likes FROM likes_producte WHERE producte_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_likes'];
    }

    public function removeLike($productId, $userId) {
        $query = "DELETE FROM likes_producte WHERE producte_id = :product_id AND usuari_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
    }

}