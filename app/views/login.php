<?php
require_once '../controllers/LoginController.php';

$loginController = new LoginController();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = $loginController->login($username, $password);

    if ($user) {
        $message = "Bienvenido, " . $user['nom'];
        // Aquí podrías redirigir al usuario o iniciar sesión.
    } else {
        $message = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../assets/css/new-css/login.css">
</head>
<body>

    <!-- Login Form -->
    <section class="login-section">
        <h1>Introdueix el Teu Usuari i Password</h1>
        <?php if ($message): ?>
            <p><?= $message; ?></p>
        <?php endif; ?>
        <form action="login.php" method="post">
            <div class="input-container">
                <input type="text" id="username" name="username" placeholder="Nom" required>
            </div>
            <div class="input-container">
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="login-button">Inicia Sessió</button>
            <button type="button" class="reset-password-button">Restableix Contrasenya</button>
        </form>
    </section>

</body>
</html>
