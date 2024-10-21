<?php
require_once 'app/controllers/VenedorController.php';
session_start();

$messages = []; // Inicializar los mensajes como un array vacío

// Verificar si el usuario ha iniciado sesión y es un vendedor
if (isset($_SESSION['loggedin']) && $_SESSION['rol'] == 'venedor') {
    $venedorId = $_SESSION['user_id']; // Obtener el ID del vendedor actual desde la sesión
    $venedorController = new VenedorController();
    $messages = $venedorController->getMessagesByVenedor($venedorId); // Obtener los mensajes
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deal_Cash</title>
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/footer.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="logo">
        <img class="header-logo" src="assets/img/logo_deal_cash.png" alt="Logo">
    </div>
    <ul class="navbar-menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="app/views/productes.php">Productes</a></li>
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
            <?php if ($_SESSION['rol'] == 'subhastador'): ?>
                <li><a href="app/views/panell_subhastador.php">Panel del Subhastador</a></li>
            <?php elseif ($_SESSION['rol'] == 'venedor'): ?>
                <li><a href="app/views/formulari_producte.php">Subir Producto</a></li>
                <li><a href="app/views/panell_venedor.php">Panel del Vendedor</a></li>
                <li><a href="app/views/missatges.php">Missatges (<?= count($messages) ?>)</a></li>
            <?php endif; ?>
            <li><a href="app/views/logout.php">Cerrar Sesión</a></li>
        <?php else: ?>
            <li><a href="app/views/login.php" class="login-button">Inicia Sessió</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Main content -->
<section class="main-section">
    <div class="main-image">
        <img src="image-placeholder.png" alt="Imagen principal">
    </div>
    <h1>Deal_Cash</h1>
    <p>Nos complace presentarte DealCash, una plataforma en línea dedicada a la compra y venta de artículos a través de subastas físicas de pequeño formato. Aquí, tanto subastadores como compradores encontrarán un espacio dinámico y accesible para gestionar sus productos y participar activamente en emocionantes subastas.</p>
</section>

<section class="secondary-section">
    <h2>H2</h2>
    <div class="secondary-content">
        <p>Nuestro objetivo es <b>facilitar el acceso a las subastas</b> a todos, independientemente de si eres un vendedor experimentado o un entusiasta que busca su próxima oportunidad de compra. Nuestra plataforma ha sido diseñada para que cualquier usuario, tanto <b>registrado</b> como <b>no registrado</b>, pueda explorar y participar en las subastas de manera segura y sencilla.
        <div class="secondary-image">
            <img src="#" alt="Imagen secundaria">
        </div>
    </div>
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
        <img class="footer-logo" src="assets/img/logo_deal_cash.png" alt="Footer logo">
    </div>
</footer>

</body>
</html>