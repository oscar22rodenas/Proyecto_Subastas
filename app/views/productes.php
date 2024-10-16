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
    <link rel="stylesheet" href="../../assets/css/new-css/header.css">
    <link rel="stylesheet" href="../../assets/css/new-css/productes.css">
    <link rel="stylesheet" href="../../assets/css/new-css/footer.css">
</head>
<body>

    <!-- Navbar -->
    <header class="header-home">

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
</header>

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
    <script src="../assets/js/product-filter.js"></script>

</body>
</html>
