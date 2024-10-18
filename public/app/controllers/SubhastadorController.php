<?php
require_once '../models/SubhastadorModel.php';
class SubhastadorController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getProductsUserName() {
        $stmt = $this->conn->prepare("SELECT p.*, u.nom_usuari FROM producte p INNER JOIN usuari u ON p.usuari_id = id_usuari");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para actualizar el estado del producto y añadir un mensaje opcional
    public function updateProductState($productId, $newState, $mensaje = '') {
        try {
            // Iniciar transacción
            $this->conn->beginTransaction();

            // Actualizar el estado del producto
            $stmt = $this->conn->prepare("UPDATE producte SET estat = :newState WHERE id_producte = :productId");
            $stmt->bindParam(':newState', $newState);
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();

            // Obtener IDs del vendedor y subastador
            // Esto asume que session está iniciada y contiene ID del subastador
            $stmt = $this->conn->prepare("SELECT usuari_id FROM producte WHERE id_producte = :productId");
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();
            $vendedorId = $stmt->fetchColumn();
            $subastadorId = $_SESSION['user_id']; // Asegúrate de que el ID del subastador esté en la sesión

            // Insertar mensaje si existe
            if ($mensaje != '') {
                $stmt = $this->conn->prepare(
                    "INSERT INTO mensajes (producto_id, vendedor_id, subastador_id, mensaje, estado) 
                    VALUES (:productoId, :vendedorId, :subastadorId, :mensaje, :newState)"
                );
                $stmt->bindParam(':productoId', $productId);
                $stmt->bindParam(':vendedorId', $vendedorId);
                $stmt->bindParam(':subastadorId', $subastadorId);
                $stmt->bindParam(':mensaje', $mensaje);
                $stmt->bindParam(':newState', $newState);
                $stmt->execute();
            }

            // Commit de transacción
            $this->conn->commit();
        } catch (Exception $e) {
            // Rollback de transacción en caso de error
            $this->conn->rollBack();
            throw $e;
        }
    }
}
?>