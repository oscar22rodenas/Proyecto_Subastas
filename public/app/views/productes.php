<?php
session_start();
require_once '../controllers/ProductController.php';
require_once '../config/depuracio_config.php';

$productController = new ProductController();
$products = $productController->getProducts();

// Manejar la acción de "Me gusta"
if (isset($_POST['like_button'])) {
    $productId = $_POST['product_id'];
    $userId = $_SESSION['user_id'];
    $productController->likeProduct($productId, $userId);
    header('Location: productes.php'); // Redireccionar para evitar reenvío del formulario
    exit;
}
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
    <header class="header">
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
    </header>

    <!-- Main content -->
    <main class="products-main">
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
                                <img src="<?= htmlspecialchars($product['foto']); ?>" alt="<?= htmlspecialchars($product['nom']); ?>">
                            </div>
                            <h2 class="titol-tercer"><?= htmlspecialchars($product['nom']); ?></h2>
                            <p><?= htmlspecialchars($product['descripcio_curta']); ?></p>
                            <p><?= htmlspecialchars($product['preu']); ?> €</p>
                            <p>Me gusta: <?= $productController->getLikesCount($product['id_producte']); ?></p>

                            <!-- Formulario para manejar "Me gusta" -->
                            <form method="POST" action="productes.php">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id_producte']); ?>">
                                <button type="submit" name="like_button">
                                    <!-- Mostrar si el usuario ya ha dado "Me gusta" o no -->
                                    <?= $productController->hasLikedProduct($product['id_producte'], $_SESSION['user_id']) ? 'Quitar me gusta' : 'Me gusta'; ?>
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Enlace al archivo JavaScript externo -->
    <script src="../../assets/js/product-filter.js"></script>

</body>

</html>
