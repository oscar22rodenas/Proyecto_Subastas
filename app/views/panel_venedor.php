<?php
require_once '../controllers/VenedorController.php';

$venedorController = new VenedorController();
$venedorId = 1; // Aquí puedes poner el ID del vendedor actual (puedes gestionarlo con sesiones)
$productos = $venedorController->getProductsByVenedor($venedorId);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tots els Productes</title>
    <link rel="stylesheet" href="../../assets/css/new-css/panel_venedor.css">
</head>
<body>
<header class="header-home">

<nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
        <li><a href="../public/home.php">Home</a></li>
        <li><a href="productes.php">Productes</a></li>
            <li><a href="login.php" class="login-button">Inicia Sessió</a></li>
            <li><a href="login.php" class="register-button">Registra't</a></li>
        </ul>
    </nav>
</header>

    <!-- Header -->
    <div class="header">
        <h1>Tots els Productes</h1>
        <button class="filter-button">FILTRAR ▼</button>
    </div>

    <!-- Main content -->
    <section class="product-section">
        <?php if (count($productos) > 0): ?>
            <?php foreach ($productos as $producto): ?>
                <div class="product-card">
                    <h2><?= htmlspecialchars($producto['nom']); ?></h2>
                    <p><?= htmlspecialchars($producto['estat']); ?>*</p>
                    <p>Preu: €<?= htmlspecialchars($producto['preu']); ?></p>
                    <p><?= htmlspecialchars($producto['descripcio_curta']); ?></p>
                    <div class="dots">● ● ●</div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="product-card">
                <h2>Ningun Producte</h2>
                <p>Pendent*</p>
                <p>Validat*</p>
                <p>Venut*</p>
                <div class="dots">● ● ●</div>
            </div>
        <?php endif; ?>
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
