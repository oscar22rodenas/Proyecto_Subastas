<?php
session_start();

// Esta función comprobará si el usuario está logueado y es un subhastador
function esSubhastador() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] == 'subhastador';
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

    // Verificar que la sesión tenga el username del subhastador
    if (!isset($_SESSION['username'])) {
        echo "Username del subhastador no está definido. Por favor, asegúrate de estar logueado.";
        exit();
    }

    $usernameSubhastador = $_SESSION['username']; // Username del subhastador logueado

    try {
        // Guardar la subhasta en la base de datos
        $sql = "INSERT INTO subhastes (data_hora, descripcio, username_subhastador) VALUES (:data_hora, :descripcio, :username_subhastador)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':data_hora', $dataHora);
        $stmt->bindParam(':descripcio', $descripcio);
        $stmt->bindParam(':username_subhastador', $usernameSubhastador);

        if ($stmt->execute()) {
            echo "Subhasta creada amb èxit!";
        } else {
            echo "Error en crear la subhasta.";
        }
    } catch (PDOException $e) {
        echo "Error en crear la subhasta: " . $e->getMessage();
    }
}
?>