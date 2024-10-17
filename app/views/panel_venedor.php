<?php
require_once '../controllers/VenedorController.php';
session_start();

// Verificar si el usuario ha iniciado sesión y es un vendedor
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'venedor') {
    header('Location: ../../public/index.php');
    exit;
}

$venedorId = $_SESSION['user_id']; // Obtener el ID del vendedor actual desde la sesión
$venedorController = new VenedorController($conn);
$productos = $venedorController->getProductsByVenedor($venedorId);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panell del Venedor</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panel_venedor.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
</head>
<body>
<nav class="navbar">
    <div class="logo">
        <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
    </div>
    <ul class="navbar-menu">
        <li><a href="../../public/index.php">Home</a></li>
        <li><a href="productes.php">Productes</a></li>
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['rol'] == 'venedor'): ?>
            <li><a href="formulari_producte.php">Subir Producto</a></li>
            <li><a href="panel_venedor.php">Panel del Vendedor</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main class="product-section">
    <h1>Tots els Productes</h1>
    <?php if (count($productos) > 0): ?>
        <section class="product-flex">
            <?php foreach ($productos as $producto): ?>
                <div class="product-card">
                    <h2><?= htmlspecialchars($producto['nom']); ?></h2>
                    <p>Estat: <?= htmlspecialchars($producto['estat']); ?></p>
                    <p>Preu: €<?= htmlspecialchars($producto['preu']); ?></p>
                    <p><?= htmlspecialchars($producto['descripcio_curta']); ?></p>
                </div>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <div class="product-card">
            <h2>Ningun Producte</h2>
            <p>Sense productes disponibles.</p>
        </div>
    <?php endif; ?>
</main>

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