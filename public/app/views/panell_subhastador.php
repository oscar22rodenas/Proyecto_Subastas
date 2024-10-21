<?php
require_once '../controllers/SubhastadorController.php';
require_once '../config/db_connection.php';
session_start();

// Verificar si el usuario ha iniciado sesión y es un subhastador
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'subhastador') {
    header('Location: ../../index.php');
    exit;
}

$subhastadorController = new SubhastadorController($conn);

// Obtener el estado seleccionado del filtro
$estadoFiltro = isset($_POST['estatFilter']) ? $_POST['estatFilter'] : '';

// Llamar al método del controlador para obtener productos según el estado
$products = $subhastadorController->getProductsUserName($estadoFiltro);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['new_state'], $_POST['message'])) {
    $subhastadorController->updateProductState($_POST['product_id'], $_POST['new_state'], $_POST['message']);
    header('Location: panell_subhastador.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panell subhastador</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panell_subhastador.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
</head>
<body>
<<<<<<< HEAD
<nav class="navbar">
    <div class="logo">
        <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
    </div>
    <ul class="navbar-menu">
        <li><a href="../../index.php">Home</a></li>
        <li><a href="productes.php">Productes</a></li>
    </ul>
</nav>
=======
    <nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
            <li><a href="../../index.php">Inici</a></li>
            <li><a href="productes.php">Productes</a></li>
        </ul>
    </nav>

    <section class="filter-section">        
        <form method="POST" action="panell_subhastador.php">
            <select id="estatFilter" name="estatFilter">
                <option value="">Filtrar por Estado</option>
                <option value="validat" <?= $estadoFiltro === 'validat' ? 'selected' : ''; ?>>Validado</option>
                <option value="rebutjat" <?= $estadoFiltro === 'rebutjat' ? 'selected' : ''; ?>>Rechazado</option>
                <option value="assignat" <?= $estadoFiltro === 'assignat' ? 'selected' : ''; ?>>Asignado</option>
                <option value="pendent" <?= $estadoFiltro === 'pendent' ? 'selected' : ''; ?>>Pendiente</option>
            </select>
            <button type="submit">Aplicar Filtros</button>
        </form>
    </section>

<main class="product-section">
    <h1>Tots els productes</h1>
    <section class="product-flex">
        <?php
        foreach ($products as $producto):
            // Asignar clase según el estado del producto
            $estadoClase = strtolower(htmlspecialchars($producto['estat']));
            ?>
            <div class="product-card <?= $estadoClase; ?>">
                <h2><?= htmlspecialchars($producto['estat']); ?></h2>
                <p><?= htmlspecialchars($producto['descripcio_llarga']); ?></p>
                <p>Nom: <?= htmlspecialchars($producto['nom']); ?></p>
                <p><?= htmlspecialchars($producto['descripcio_curta']); ?></p>
                <p>Preu: €<?= htmlspecialchars($producto['preu']); ?></p>
                <p>Subido por: <?= htmlspecialchars($producto['nom_usuari']); ?></p>

                <form method="post" action="panell_subhastador.php">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($producto['id_producte']); ?>">
                    <select name="new_state" required>
                        <option value="validat" <?= $producto['estat'] === 'validat' ? 'selected' : ''; ?>>Validar</option>
                        <option value="rebutjat" <?= $producto['estat'] === 'rebutjat' ? 'selected' : ''; ?>>Rechazar</option>
                        <option value="assignat" <?= $producto['estat'] === 'assignat' ? 'selected' : ''; ?>>Asignar</option>
                        <option value="venut" <?= $producto['estat'] === 'venut' ? 'selected' : ''; ?>>Vender</option>
                    </select>
                    <textarea name="message" placeholder="Escribe un mensaje al vendedor (opcional)"></textarea>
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
