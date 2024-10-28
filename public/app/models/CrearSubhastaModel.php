<?php
session_start();

// Esta función comprobará si el usuario está logueado y es un subhastador
function esSubhastador() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'subhastador';
}

// Redirigir al usuario a la página de login si no está logueado como subhastador
if (!esSubhastador()) {
    header("Location: ../views/login.php");
    exit();
}

// Manejar la lógica del formulario de creación de subhasta
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require '../config/db_connection.php'; // Conecta a la base de datos

    $dataHora = $_POST['dataHora'];
    $descripcio = $_POST['descripcio'];
    $percentatge = isset($_POST['percentatge']) ? $_POST['percentatge'] : 10; // Valor por defecto

    // Verificar que la sesión tenga el nom_usuari del subhastador
    if (empty($_SESSION['nom_usuari'])) {
        echo "Username del subhastador no está definido. Por favor, asegúrate de estar logueado.";
        exit();
    }

    $usernameSubhastador = $_SESSION['nom_usuari']; // Username del subhastador logueado

    try {
        // Obtener el id del subhastador
        $sql = "SELECT id_usuari FROM usuari WHERE nom_usuari = :username";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':username', $usernameSubhastador);
        $stmt->execute();
        $subhastador = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$subhastador) {
            echo "El subhastador no existe en la base de datos.";
            exit();
        }

        $subhastadorId = $subhastador['id_usuari'];

        // Guardar la subhasta en la base de datos, incluyendo el percentatge
        $sql = "INSERT INTO subhasta (data_hora, descripcio, percentatge, subhastador_id) VALUES (:data_hora, :descripcio, :percentatge, :subhastador_id)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':data_hora', $dataHora);
        $stmt->bindParam(':descripcio', $descripcio);
        $stmt->bindParam(':percentatge', $percentatge);
        $stmt->bindParam(':subhastador_id', $subhastadorId);

        if ($stmt->execute()) {
            // Redirigir a la página de listado de subhastes
            header("Location: ../views/subhastes.php");
            exit();
        } else {
            echo "Error en crear la subhasta.";
        }
    } catch (PDOException $e) {
        echo "Error en crear la subhasta: " . $e->getMessage();
    }
}
?>