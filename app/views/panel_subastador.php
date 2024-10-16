<?php
require_once '../controllers/SubastaController.php';
require_once '../../app/config/db_connection.php';  // Ruta ajustada al archivo de conexión
session_start();

// Verificar si el usuario ha iniciado sesión y es un subastador
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'subhastador') {
    header('Location: ../../public/index.php');
    exit;
}

$subastaController = new SubastaController($conn);
$productos = $subastaController->getProducts();

// Actualizar estado del producto si se envía un formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['new_state'])) {
    $subastaController->updateProductState($_POST['product_id'], $_POST['new_state']);
    header('Location: panel_subastador.php');
    exit;
}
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
            <li><a href="../../public/index.php">Home</a></li>
            <li><a href="productes.php">Productes</a></li>
            <li><a href="login.php" class="logout-button">Cerrar Sesión</a></li>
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

                <form method="post" action="panel_subastador.php">
                    <input type="hidden" name="product_id" value="<?= $producto['id_producte']; ?>">
                    <select name="new_state">
                        <option value="validat" <?= $producto['estat'] === 'validat' ? 'selected' : ''; ?>>Validar</option>
                        <option value="rebutjat" <?= $producto['estat'] === 'rebutjat' ? 'selected' : ''; ?>>Rechazar</option>
                        <option value="assignat" <?= $producto['estat'] === 'assignat' ? 'selected' : ''; ?>>Asignar</option>
                        <option value="venut" <?= $producto['estat'] === 'venut' ? 'selected' : ''; ?>>Vender</option>
                    </select>
                    <button type="submit">Actualizar Estado</button>
                </form>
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