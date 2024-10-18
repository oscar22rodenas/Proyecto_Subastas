<?php
require_once '../controllers/VenedorController.php';
session_start();

// Verificar si el usuario ha iniciado sesión y es un vendedor
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'venedor') {
    header('Location: ../../public/index.php');
    exit;
}

$venedorId = $_SESSION['user_id']; // Obtener el ID del vendedor actual desde la sesión
$venedorController = new VenedorController();
$products = $venedorController->getProductsByVenedor($venedorId);
$messages = $venedorController->getMessagesByVenedor($venedorId);
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panell del Venedor</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panel_venedor.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
</head>
<body>
<header class="header">
    <nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
            <li><a href="../../public/index.php">Inici</a></li>
            <li><a href="productes.php">Productes</a></li>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['rol'] == 'venedor'): ?>
                <li><a href="formulari_producte.php">Pujar Producte</a></li>
                <li><a href="panell_venedor.php">Panell del Venedor</a></li>
                <li><a href="missatges.php">Missatges (<?= count($messages) ?>)</a></li>
                <li><a href="logout.php">Tancar Sessió</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main class="product-section">
    <section class="product-section">
        <?php if (count($products) > 0): ?>
            <h1>Tots els Productes</h1>
            <section class="product-flex">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?= $product['foto']; ?>" alt="<?= $product['nom']; ?>">
                        </div>
                        <h2><?= htmlspecialchars($product['nom']); ?></h2>
                        <p><?= htmlspecialchars($product['descripcio_curta']); ?></p>
                        <p>Estat: <?= htmlspecialchars($product['estat']); ?></p>
                        <p>Preu: €<?= htmlspecialchars($product['preu']); ?></p>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php else: ?>
            <div class="product-card">
                <h2>Ningun Producte</h2>
                <p>Sense productes disponibles.</p>
            </div>
        <?php endif; ?>
    </section>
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