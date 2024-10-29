<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../controllers/ProductController.php';
require_once '../config/depuracio_config.php';

$productController = new ProductController();

// Número máximo de productos por página
$limit = 15;

// Página actual desde la URL, por defecto es 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Obtener los productos de la página actual
$products = $productController->getProductsPaginated($limit, $offset);

// Calcular el total de productos y páginas
$totalProducts = $productController->getTotalProducts();
$totalPages = ceil($totalProducts / $limit);

$guestId = session_id();

// Lógica para el botón de "me gusta"
if (isset($_POST['like_button'])) {
    $productId = $_POST['product_id'];
    $userId = $_SESSION['user_id'] ?? null;

    $productController->likeProduct($productId, $userId);

    header('Location: productes.php?page=' . $page);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productes</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/productes.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
    <link rel="icon" href="../../assets/img/favicon.ico" type="image/x-icon">
</head>

<body>
    <!-- Header -->
    <?php include 'header.php'; ?>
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
                            <p class="text-likes">Likes: <?= $productController->getLikesCount($product['id_producte']); ?></p>
                            <form method="POST" action="productes.php">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id_producte']); ?>">

                                <?php
                                // Verificamos si el usuario está registrado o es invitado
                                $userId = $_SESSION['user_id'] ?? null;
                                $guestId = $userId ? null : session_id();

                                if ($productController->hasLikedProduct($product['id_producte'], $userId, $guestId)): ?>
                                    <a class="eliminar-like">
                                        <button type="submit" name="like_button">
                                            <i class="fa-solid fa-heart"></i>
                                        </button>
                                    </a>
                                <?php else: ?>
                                    <a class="donar-like">
                                    <button type="submit" name="like_button">
                                        <i class="fa-regular fa-heart"></i>
                                    </button>
                                    </a>
                                <?php endif; ?>
                            </form>

                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <!-- Navegación de paginación -->
<div class="paginacio">
    <?php if ($page > 1): ?>
        <a href="productes.php?page=<?= $page - 1; ?>">←</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="productes.php?page=<?= $i; ?>" <?= $i === $page ? 'class="actiu"' : ''; ?>><?= $i; ?></a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="productes.php?page=<?= $page + 1; ?>">→</a>
    <?php endif; ?>
</div>

        </section>
    </main>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Enlace al archivo JavaScript externo -->
    <script src="../../assets/js/script.js"></script>

</body>

</html>