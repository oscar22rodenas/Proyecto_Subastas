<?php
class ProductModel {
    private $conn;

    public function __construct() {
        // Conexión a la base de datos
        require '../config/db_connection.php';
        $this->conn = $conn;
    }

    // Obtener todos los productos
    public function getProducts() {
        $stmt = $this->conn->prepare("SELECT * FROM producte");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Insertar un nuevo producto en la base de datos
    public function insertProduct($nom, $descripcioCurta, $descripcioLlarga, $imatge, $preu, $observacions, $userId, $rol) {
        $stmt = $this->conn->prepare("INSERT INTO producte (nom, descripcio_curta, descripcio_llarga, imatge, preu, observacions, usuari_id, rol)
                                      VALUES (:nom, :descripcioCurta, :descripcioLlarga, :imatge, :preu, :observacions, :userId, :rol)");
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':descripcioCurta', $descripcioCurta);
        $stmt->bindParam(':descripcioLlarga', $descripcioLlarga);
        $stmt->bindParam(':imatge', $imatge);
        $stmt->bindParam(':preu', $preu);
        $stmt->bindParam(':observacions', $observacions);
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':rol', $rol);
        $stmt->execute();
    }

    // Verificar si el usuario ya ha dado "Me gusta" a un producto
    public function hasLikedProduct($productId, $userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total_likes FROM likes_producte WHERE id_producte = :productId AND usuari_id = :userId");
        $stmt->bindParam(':productId', $productId);
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_likes'] > 0;
    }

    // Añadir "Me gusta"
    public function addLike($productId, $userId) {
        $stmt = $this->conn->prepare("INSERT INTO likes_producte (id_producte, usuari_id) VALUES (:productId, :userId)");
        $stmt->bindParam(':productId', $productId);
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
    }

    // Eliminar "Me gusta"
    public function removeLike($productId, $userId) {
        $stmt = $this->conn->prepare("DELETE FROM likes_producte WHERE id_producte = :productId AND usuari_id = :userId");
        $stmt->bindParam(':productId', $productId);
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
    }

    // Obtener el número de "Me gusta" de un producto
    public function getLikesCount($productId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total_likes FROM likes_producte WHERE id_producte = :productId");
        $stmt->bindParam(':productId', $productId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_likes'];
    }

    // Obtener los productos por usuario
    public function getProductsByUserId($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM producte WHERE usuari_id = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener todos los productos (para el subhastador)
    public function getAllProducts() {
        $stmt = $this->conn->prepare("SELECT * FROM producte");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar el estado del producto
    public function updateProductState($productId, $newState) {
        $stmt = $this->conn->prepare("UPDATE producte SET estat = :newState WHERE id_producte = :productId");
        $stmt->bindParam(':newState', $newState);
        $stmt->bindParam(':productId', $productId);
        $stmt->execute();
    }
}
?>
