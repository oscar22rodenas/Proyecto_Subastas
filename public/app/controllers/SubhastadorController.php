<?php
require_once '../models/SubhastaModel.php';
require '../config/db_connection.php';

class SubhastadorController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Añadimos un método para listar las subhastes
    public function listarSubhastes($status = 'totes', $fechaInicio = null, $fechaFin = null) {
        $subhastaModel = new SubhastaModel($this->conn);
        return $subhastaModel->obtenirSubhastes($status, $fechaInicio, $fechaFin);
    }

    // Método para mostrar detalles de una subhasta
    public function mostrarSubhasta($id) {
        $subhastaModel = new SubhastaModel($this->conn);
        return $subhastaModel->obtenirSubhasta($id);
    }

    // Método para mostrar detalles de una subhasta incluyendo productos asignados
    public function mostrarSubhastaAmbProductes($id) {
        $subhastaModel = new SubhastaModel($this->conn);
        return $subhastaModel->obtenirSubhastaAmbProductes($id);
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

            if ($mensaje != '') {
                $stmt = $this->conn->prepare("INSERT INTO missatge (producte_id, venedor_id, missatge, estat) 
                                              VALUES (:productoId, :vendedorId, :mensaje, :newState)");
                $stmt->bindParam(':productoId', $productId);
                $stmt->bindParam(':vendedorId', $vendedorId);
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

    // Nueva función para asignar producto a subasta
    public function assignProductToAuction($productId, $auctionId) {
        try {
            $inTransaction = $this->conn->inTransaction();
            if (!$inTransaction) {
                $this->conn->beginTransaction();
            }

            $newState = 'assignat'; // Utilizamos un valor permitido por el ENUM
            error_log("Intentando asignar el estado: '$newState'");

            // Cambiar estado del producto a "assignat"
            $stmt = $this->conn->prepare("UPDATE producte SET estat = :newState, subhasta_id = :auctionId WHERE id_producte = :productId");
            $stmt->bindParam(':newState', $newState);
            $stmt->bindParam(':productId', $productId);
            $stmt->bindParam(':auctionId', $auctionId);
            $stmt->execute();

            if (!$inTransaction) {
                $this->conn->commit();
            }
        } catch (Exception $e) {
            if (!$inTransaction) {
                $this->conn->rollBack();
            }
            error_log($e->getMessage()); // Registro del error
            throw $e;
        }
    }

    // Nueva función para desasignar producto de subasta
    public function unassignProductFromAuction($productId) {
        try {
            $inTransaction = $this->conn->inTransaction();
            if (!$inTransaction) {
                $this->conn->beginTransaction();
            }

            // Cambiar estado del producto a "pendent"
            $newState = 'pendent'; // Utilizamos un valor permitido por el ENUM
            error_log("Intentando asignar el estado: '$newState'");

            $stmt = $this->conn->prepare("UPDATE producte SET estat = :newState, subhasta_id = NULL WHERE id_producte = :productId");
            $stmt->bindParam(':newState', $newState);
            $stmt->bindParam(':productId', $productId);
            $stmt->execute();

            if (!$inTransaction) {
                $this->conn->commit();
            }
        } catch (Exception $e) {
            if (!$inTransaction) {
                $this->conn->rollBack();
            }
            error_log($e->getMessage()); // Registro del error
            throw $e;
        }
    }

    // Nueva función para cambiar el estado de la subhasta
    public function cambiarEstadoSubhasta($subhastaId, $nuevoEstado) {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("UPDATE subhasta SET estat = :nuevoEstado WHERE id_subhasta = :subhastaId");
            $stmt->bindParam(':nuevoEstado', $nuevoEstado);
            $stmt->bindParam(':subhastaId', $subhastaId);
            $stmt->execute();

            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
}
?>
