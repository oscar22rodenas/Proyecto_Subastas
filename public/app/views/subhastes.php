<?php
session_start();

// Esta función comprobará si el usuario está logueado
function estaLogueado() {
    return isset($_SESSION['username']);
}

// Redirigir al usuario a la página de login si no está logueado
if (!estaLogueado()) {
    header("Location: ../views/login.php");
    exit();
}

require '../config/db_connection.php'; // Conecta a la base de datos

try {
    // Recupera todas las subhastes de la base de datos
    $sql = "SELECT data_hora, descripcio, username_subhastador FROM subhastes";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    // Recuperar todas las filas como un array asociativo
    $subhastes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error en recuperar les subhastes: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Veure Subhastes</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
    <link rel="icon" href="../../assets/img/favicon.ico" type="image/x-icon">
</head>
<body>
<h1>Subhastes Creats</h1>
<table border="1">
    <thead>
    <tr>
        <th>Data i Hora</th>
        <th>Descripció</th>
        <th>Subhastador</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($subhastes as $subhasta): ?>
        <tr>
            <td><?php echo htmlspecialchars($subhasta['data_hora']); ?></td>
            <td><?php echo htmlspecialchars($subhasta['descripcio']); ?></td>
            <td><?php echo htmlspecialchars($subhasta['username_subhastador']); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>