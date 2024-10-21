<?php
require_once '../controllers/ProductController.php';
require_once '../config/depuracio_config.php';

$productController = new ProductController();
$products = $productController->getProducts();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productes</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/productes.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
        <li><a href="../../index.php">Inici</a></li>
        <li><a href="productes.php">Productes</a></li>
            <li><a href="login.php" class="login-button">Inicia Sessió</a></li>
            <li><a href="login.php" class="register-button">Registra't</a></li>
        </ul>
    </nav>

    <!-- Main content -->
    <section class="products-section">
        <h1>Productes</h1>
        <!-- Buscador y Filtro -->
        <section class="filter-section">
            <input type="text" id="searchBar" placeholder="Buscar producto...">
            
            <select id="priceFilter">
                <option value="">Filtrar por precio</option>
                <option value="0-50">0 - 50 €</option>
                <option value="50-100">50 - 100 €</option>
                <option value="100-200">100 - 200 €</option>
            </select>
        
            <button onclick="filterProducts()">Aplicar Filtros</button>
        </section>

        <div class="product-flex">
    <?php foreach ($products as $product): ?>
        <?php if (DEBUG_VISIBILITY_PRODUCT || $product['validat']): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?= $product['foto']; ?>" alt="<?= $product['nom']; ?>">
                </div>
                <h2 class="titol-tercer"><?= $product['nom']; ?></h2>
                <p><?= $product['descripcio_curta']; ?></p>
                <p><?= $product['preu']; ?> €</p>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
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
        <img class="footer-logo" src="../../assets/img/logo_deal_cash.png" alt="Footer logo">
        </div>
    </footer>

    <!-- Enlace al archivo JavaScript externo -->
    <script src="../../assets/js/product-filter.js"></script>

</body>
</html>
