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
                header('Location: ../../public/index.php');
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
    <link rel="stylesheet" href="../../assets/css/new-css/header.css">
    <link rel="stylesheet" href="../../assets/css/new-css/login.css">
    <link rel="stylesheet" href="../../assets/css/new-css/footer.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
        <li><a href="../../public/index.php">Home</a></li>
        <li><a href="productes.php">Productes</a></li>
            <li><a href="login.php" class="login-button">Inicia Sessió</a></li>
            <li><a href="login.php" class="register-button">Registra't</a></li>
        </ul>
    </nav>
    <!-- Login Form -->
    <div class="form">
        <section class="login-section">
            <h1>Introdueix el Teu Usuari i Password</h1>
            <form action="login.php" method="post">
                <?php if (isset($error)): ?>
                    <p class="error"><?= htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <div class="input-container">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" placeholder="Nom" required>
                </div>
                <div class="input-container">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="login-button">Inicia Sessió</button>
                <button type="button" class="reset-password-button">Restableix Contrasenya</button>
            </form>
        </section>
    </div>
    <footer class="footer">
        <div class="footer-section">
            <ul>
                <li>Privacitat</li>
                <li>Termes d'us</li>
                <li>Preferencia de Cookies</li>
            </ul>
        </div>
        <div class="footer-section">
            <ul>
                <li>Óscar Ródenas Luján</li>
                <li>Fernando Viedma Maza</li>
                <li>Pau Aranda Minguet</li>
            </ul>
        </div>
        <div class="footer-section">
        <img class="footer-logo" src="../../assets/img/logo_deal_cash.png" alt="Footer logo">
        </div>
    </footer>
</body>
</html>
