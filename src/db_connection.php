<?php
$dsn = 'mysql:host=127.0.0.1;port=3307;dbname=deal_cash;charset=utf8';
$username = 'vagrant';
$password = 'abc.123';

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión exitosa a la base de datos<br>";

    // Ejemplo de consulta para obtener los usuarios
    $stmt = $pdo->query('SELECT * FROM usuari');

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id_usuari'] . " - Nombre: " . $row['nom'] . " " . $row['cognom'] . "<br>";
    }
} catch (PDOException $e) {
    echo "Error en la conexión: " . $e->getMessage();
}
?>
