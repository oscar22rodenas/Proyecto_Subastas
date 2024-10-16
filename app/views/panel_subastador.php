<?php
require_once '../controllers/SubastaController.php';

$subastaController = new SubastaController();
$productos = $subastaController->getProducts();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subastas</title>
    <link rel="stylesheet" href="../../assets/css/new-css/panel_subastador.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../imgs/favicon.ico">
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

    <h1>Tots els productes</h1>

    <main class="container">
        <div class="filter-section">
            <button class="filter-button">Filtre ▼</button>
        </div>
        
        <section class="product-grid">
            <?php foreach ($productos as $producto): ?>
                <div class="product-card <?= htmlspecialchars($producto['estat']) ?>">
                    <h2><?= htmlspecialchars($producto['estat']); ?></h2>
                    <p><?= htmlspecialchars($producto['descripcio_llarga']); ?></p>
                    <p>Nom: <?= htmlspecialchars($producto['nom']); ?></p>
                    <p><?= htmlspecialchars($producto['descripcio_curta']); ?></p>
                    <p>Preu: €<?= htmlspecialchars($producto['preu']); ?></p>
                </div>
            <?php endforeach; ?>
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
