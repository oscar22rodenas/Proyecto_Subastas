<?php
session_start();
require_once '../../app/config/db_connection.php';  // Ruta ajustada al archivo de conexión

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // Preparar y ejecutar la consulta
        $stmt = $conn->prepare("SELECT id_usuari, rol FROM usuari WHERE nom_usuari = :username AND contrasenya = :password");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        // Verificar las credenciales
        if ($stmt->rowCount() == 1) {
            // Usuario encontrado
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id_usuari'];
            $_SESSION['rol'] = $user['rol'];

            // Redirigir según el rol del usuario
            if ($user['rol'] === 'venedor') {
                header('Location: panel_venedor.php');
            } elseif ($user['rol'] === 'subhastador') {
                header('Location: panel_subastador.php');
            } else {
                header('Location: ../../public/home.php');
            }
            exit;
        } else {
            // Credenciales incorrectas
            $error = "Credenciales incorrectas. Inténtalo de nuevo.";
        }
    } catch (PDOException $e) {
        $error = "Error al conectar con la base de datos: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>
<form method="post">
    <h2>Login</h2>
    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <div class="input-group">
        <label for="username">Usuario</label>
        <input type="text" id="username" name="username" required>
    </div>
    <div class="input-group">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit">Iniciar Sesión</button>
</form>
</body>
</html>