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

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panell del Venedor</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panell_venedor.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
    <link rel="icon" href="../../assets/img/favicon.ico" type="image/x-icon">
</head>

<body>

    <!-- Header -->
    <?php include 'header.php'; ?>

    <!-- Productos -->
    <main class="product-main">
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

    <!-- Footer -->
    <?php include 'footer.php'; ?>

</body>

</html>