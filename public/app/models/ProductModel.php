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

    // Obtener productos por usuario
    public function getProductsByUserId($userId) {
        $query = "SELECT * FROM producte WHERE usuari_id = :userId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId);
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

    // Método para actualizar el estado del producto
    public function updateProductState($productId, $newState) {
        $query = "UPDATE producte SET estat = :newState WHERE id_producte = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':newState', $newState);
        $stmt->bindParam(':productId', $productId);
        return $stmt->execute();
    }

    // Método para obtener el subhastador por ID de producto
    public function getSubhastadorByProductId($productId) {
        $query = "SELECT s.email FROM producte p
                  JOIN subhasta s ON p.id_subhasta = s.id
                  WHERE p.id_producte = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Método para comprobar si un usuario ha dado "Me gusta" a un producto
    public function hasLikedProduct($productId, $userId = null, $guestId = null) {
        if ($userId) {
            $query = "SELECT * FROM likes_producte WHERE producte_id = :product_id AND usuari_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_id', $productId);
            $stmt->bindParam(':user_id', $userId);
        } else {
            $query = "SELECT * FROM likes_producte WHERE producte_id = :product_id AND guest_id = :guest_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_id', $productId);
            $stmt->bindParam(':guest_id', $guestId);
        }
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function addLike($productId, $userId = null, $guestId = null) {
        $query = "INSERT INTO likes_producte (producte_id, usuari_id, guest_id) VALUES (:product_id, :user_id, :guest_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':guest_id', $guestId);
        $stmt->execute();
    }

    public function removeLike($productId, $userId = null, $guestId = null) {
        if ($userId) {
            $query = "DELETE FROM likes_producte WHERE producte_id = :product_id AND usuari_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $userId);
        } else {
            $query = "DELETE FROM likes_producte WHERE producte_id = :product_id AND guest_id = :guest_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':guest_id', $guestId);
        }
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
    }

    public function getLikesCount($productId) {
        $query = "SELECT COUNT(*) as total_likes FROM likes_producte WHERE producte_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_likes'];
    }

    public function getProductsPaginated($limit, $offset) {
        $query = "SELECT * FROM producte WHERE estat = 'validat' LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalProducts() {
        $query = "SELECT COUNT(*) as total FROM producte WHERE estat = 'validat'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getAllProducts() {
        $query = "SELECT * FROM producte"; // Obtener todos los productos
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }    
}
?>
