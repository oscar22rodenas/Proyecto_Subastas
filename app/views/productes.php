<?php
require_once '../controllers/ProductController.php';

$productController = new ProductController();
$products = $productController->getProducts();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productes</title>
    <link rel="stylesheet" href="../../assets/css/new-css/productes.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <img src="../assets/img/logo_deal_cash.png" alt="Logo" >
        </div>
        <ul class="navbar-menu">
            <li><a href="home.php">Home</a></li>
            <li><a href="productes.php">Productes</a></li>
            <li><a href="login.php" class="login-button">Inicia Sessió</a></li>
            <li><a href="login.php" class="register-button">Registra't</a></li>
        </ul>
    </nav>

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

    <!-- Main content -->
    <section class="products-section">
        <h1>Productes</h1>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card product" data-price="<?= $product['preu']; ?>">
                    <div class="product-image">
                        <img src="<?= $product['foto']; ?>" alt="<?= $product['nom']; ?>">
                    </div>
                    <h2 class="titol-tercer"><?= $product['nom']; ?></h2>
                    <p><?= $product['descripcio_curta']; ?></p>
                    <p><?= $product['preu']; ?> €</p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-links">
            <p>Privacitat | Termes d'us | Preferencia de Cookies</p>
            <p>Óscar Ródenas Luján | Fernando Viedma Maza | Pau Aranda Minguet</p>
        </div>
        <div class="footer-logo">
            <img src="../assets/img/logo_deal_cash.png" alt="Footer Logo">
        </div>
    </footer>

    <!-- Enlace al archivo JavaScript externo -->
    <script src="../assets/js/product-filter.js"></script>

</body>
</html>
