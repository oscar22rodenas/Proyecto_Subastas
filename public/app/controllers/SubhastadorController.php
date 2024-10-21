<?php
class SubhastadorController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Método para obtener productos filtrados por estado o todos si no hay filtro
    public function getProductsUserName($estadoFiltro = '') {
        if (!empty($estadoFiltro)) {
            // Si el estado está definido, filtrar los productos
            $stmt = $this->conn->prepare("SELECT p.*, u.nom_usuari 
                                          FROM producte p 
                                          INNER JOIN usuari u ON p.usuari_id = u.id_usuari 
                                          WHERE p.estat = :estadoFiltro");
            $stmt->bindParam(':estadoFiltro', $estadoFiltro);
        } else {
            // Si no hay filtro, mostrar todos los productos
            $stmt = $this->conn->prepare("SELECT p.*, u.nom_usuari 
                                          FROM producte p 
                                          INNER JOIN usuari u ON p.usuari_id = u.id_usuari");
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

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
            $stmt = $this->conn->prepare("SELECT usuari_id FROM producte WHERE id_producte = :productId");
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();
            $vendedorId = $stmt->fetchColumn();
            $subastadorId = $_SESSION['user_id']; // Asegúrate de que el ID del subastador esté en la sesión

            // Insertar mensaje si existe
            if ($mensaje != '') {
                $stmt = $this->conn->prepare("INSERT INTO mensajes (producto_id, vendedor_id, subastador_id, mensaje, estado) 
                                              VALUES (:productoId, :vendedorId, :subastadorId, :mensaje, :newState)");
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

    public function updateProductDescriptions($productId, $descripcio_llarga, $descripcio_curta) {
        try {
            // Iniciar transacción
            $this->conn->beginTransaction();

            // Actualizar las descripciones del producto
            $stmt = $this->conn->prepare("UPDATE producte SET descripcio_llarga = :descripcio_llarga, descripcio_curta = :descripcio_curta WHERE id_producte = :productId");
            $stmt->bindParam(':descripcio_llarga', $descripcio_llarga);
            $stmt->bindParam(':descripcio_curta', $descripcio_curta);
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();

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