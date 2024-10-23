<?php 
require_once '../models/SubhastaModel.php';
require_once '../models/SubhastadorModel.php';
require '../config/db_connection.php';

class SubhastadorController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Obtener productos con nombre de usuario
    public function getProductsUserName($estadoFiltro = '') {
        if (!empty($estadoFiltro)) {
            $stmt = $this->conn->prepare("SELECT p.*, u.nom_usuari 
                                          FROM producte p 
                                          INNER JOIN usuari u ON p.usuari_id = u.id_usuari 
                                          WHERE p.estat = :estadoFiltro");
            $stmt->bindParam(':estadoFiltro', $estadoFiltro);
        } else {
            $stmt = $this->conn->prepare("SELECT p.*, u.nom_usuari 
                                          FROM producte p 
                                          INNER JOIN usuari u ON p.usuari_id = u.id_usuari");
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar el estado del producto
    public function updateProductState($productId, $newState, $mensaje = '') {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("UPDATE producte SET estat = :newState WHERE producte_id = :productId");
            $stmt->bindParam(':newState', $newState);
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();

            $stmt = $this->conn->prepare("SELECT usuari_id FROM producte WHERE producte_id = :productId");
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();
            $vendedorId = $stmt->fetchColumn();
            $subastadorId = $_SESSION['user_id'];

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

            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // Actualizar descripciones del producto
    public function updateProductDescriptions($productId, $descripcio_llarga, $descripcio_curta) {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("UPDATE producte SET descripcio_llarga = :descripcio_llarga, descripcio_curta = :descripcio_curta WHERE producte_id = :productId");
            $stmt->bindParam(':descripcio_llarga', $descripcio_llarga);
            $stmt->bindParam(':descripcio_curta', $descripcio_curta);
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();

            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // Obtener el número de "Me gusta" de un producto
    public function getLikesCount($productId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total_likes FROM likes_producte WHERE producte_id = :product_id");
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_likes'];
    }

    // Verificar si el usuario ya ha dado "Me gusta" a un producto
    public function userHasLiked($productId, $userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total_likes FROM likes_producte WHERE producte_id = :productId AND usuari_id = :userId");
        $stmt->bindParam(':productId', $productId);
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_likes'] > 0;
    }

    // Alternar el estado de "Me gusta"
    public function toggleLike($productId, $userId) {
        if ($this->userHasLiked($productId, $userId)) {
            // Si ya ha dado me gusta, eliminamos el registro
            $stmt = $this->conn->prepare("DELETE FROM likes_producte WHERE producte_id = :productId AND usuari_id = :userId");
            $stmt->bindParam(':productId', $productId);
            $stmt->bindParam(':userId', $userId);
            $result = $stmt->execute();

            if ($result) {
                return false; // Indicamos que se ha quitado el "me gusta"
            } else {
                throw new Exception("Error al eliminar el me gusta.");
            }
        } else {
            // Si no ha dado me gusta, insertamos el registro
            $stmt = $this->conn->prepare("INSERT INTO likes_producte (producte_id, usuari_id) VALUES (:productId, :userId)");
            $stmt->bindParam(':productId', $productId);
            $stmt->bindParam(':userId', $userId);
            $result = $stmt->execute();

            if ($result) {
                return true; // Indicamos que se ha añadido el "me gusta"
            } else {
                throw new Exception("Error al añadir el me gusta.");
            }
        }
    }

    // Crear una nueva subasta
    public function crearSubhasta() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataHora = $_POST['dataHora'] ?? '';
            $descripcio = $_POST['descripcio'] ?? '';

            if ($this->validarEntrades($dataHora, $descripcio)) {
                try {
                    $this->conn->beginTransaction();

                    $stmt = $this->conn->prepare("INSERT INTO subhasta (data_hora, descripcio, ubicacio) 
                                                  VALUES (:data_hora, :descripcio, 'Ubicació predeterminada')");
                    $stmt->bindParam(':data_hora', $dataHora);
                    $stmt->bindParam(':descripcio', $descripcio);
                    $stmt->execute();

                    $this->conn->commit();

                    echo "Subhasta creada exitosament.";
                } catch (Exception $e) {
                    $this->conn->rollBack();
                    throw $e;
                }
            } else {
                echo "Si us plau, completi tots els camps obligatoris.";
            }
        } else {
            $this->mostrarFormulariCreacio();
        }
    }

    private function validarEntrades($dataHora, $descripcio) {
        return !empty($dataHora) && !empty($descripcio);
    }

    private function mostrarFormulariCreacio() {
        include 'views/subhasta_form.php';
    }
}
?>
