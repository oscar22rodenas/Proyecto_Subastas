<?php
require_once '../models/SubhastaModel.php';
require '../config/db_connection.php';

class SubhastadorController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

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

    public function updateProductState($productId, $newState, $mensaje = '') {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("UPDATE producte SET estat = :newState WHERE id_producte = :productId");
            $stmt->bindParam(':newState', $newState);
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();

            $stmt = $this->conn->prepare("SELECT usuari_id FROM producte WHERE id_producte = :productId");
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

    public function updateProductDescriptions($productId, $descripcio_llarga, $descripcio_curta) {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("UPDATE producte SET descripcio_llarga = :descripcio_llarga, descripcio_curta = :descripcio_curta WHERE id_producte = :productId");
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

    // Nueva funcionalidad para crear subhastas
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

    public function getLikesCount($productId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total_likes FROM likes_producte WHERE producte_id = :product_id");
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_likes'];
    }
}
?>