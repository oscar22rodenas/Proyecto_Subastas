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
}