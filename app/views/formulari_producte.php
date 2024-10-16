<?php
require_once '../controllers/ProductController.php';
require_once '../controllers/LoginController.php';

$loginController = new LoginController();
session_start(); // Iniciar la sesión para obtener el rol del usuario

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

$producteController = new ProductController();
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Llamar al controlador para crear el producto
    $success = $producteController->crearProducte($_POST, $_SESSION['user_id']); // Ahora también pasamos el id del usuario

    // Redirigir al panel correspondiente basado en el rol del usuario
    if ($_SESSION['rol'] === 'subhastador') {
        header("Location: panel_subastador.php");
    } elseif ($_SESSION['rol'] === 'venedor') {
        header("Location: panel_venedor.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Producto</title>
    <link rel="stylesheet" href="../../assets/css/new-css/header.css">
    <link rel="stylesheet" href="../../assets/css/new-css/formulari_producte.css">
    <link rel="stylesheet" href="../../assets/css/new-css/footer.css">
</head>
<body>

<!-- Header -->
<nav class="navbar">
    <div class="logo">
        <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
    </div>
    <ul class="navbar-menu">
        <li><a href="../app/public/index.php">Home</a></li>
        <li><a href="productes.php">Productes</a></li>
        <li><a href="login.php" class="login-button">Inicia Sessió</a></li>
        <li><a href="login.php" class="register-button">Registra't</a></li>
    </ul>
</nav>
<!-- Formulario -->
<section class="form-section">
    <h1>Omple els Següents Camps:</h1>

    <?php if ($success): ?>
        <p>Producto creado con éxito.</p>
    <?php endif; ?>

    <form action="formulari_producte.php" method="post" enctype="multipart/form-data">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="descripcio-curta">Descripció Curta</label>
        <input type="text" id="descripcio-curta" name="descripcio-curta" required>

        <label for="imatge">Selecciona la Imatge</label>
        <input type="file" id="imatge" name="imatge" accept="image/*" required>

        <label for="descripcio-llarga">Descripció Llarga</label>
        <input type="text" id="descripcio-llarga" name="descripcio-llarga" required>

        <label for="preu">Preu</label>
        <input type="text" id="preu" name="preu" required>

        <label for="observacions">Observacions</label>
        <input type="text" id="observacions" name="observacions">

        <button type="submit">PUBLICAR PRODUCTE</button>
    </form>
</section>

<!-- Footer -->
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
