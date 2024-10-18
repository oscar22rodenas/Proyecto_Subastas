
<?php
require_once '../controllers/SubastaController.php';
require_once '../config/db_connection.php';
session_start();

// Verificar si el usuario ha iniciado sesión y es un subhastador
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'subhastador') {
    header('Location: ../../index.php');
    exit;
}

$subastaController = new SubastaController($conn);
$productos = $subastaController->getProductsUserName();

// Actualizar estado del producto si se envía un formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['new_state'], $_POST['message'])) {
    $subastaController->updateProductState($_POST['product_id'], $_POST['new_state'], $_POST['message']);
    header('Location: panel_subastador.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panell subhastador</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panel_subastador.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
</head>
<body>
<<<<<<< HEAD
<nav class="navbar">
    <div class="logo">
        <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
    </div>
    <ul class="navbar-menu">
        <li><a href="../../public/index.php">Home</a></li>
        <li><a href="productes.php">Productes</a></li>
    </ul>
</nav>
=======
    <nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
            <li><a href="../../public/index.php">Inici</a></li>
            <li><a href="productes.php">Productes</a></li>
        </ul>
    </nav>
>>>>>>> bb66bc73a670b64d60e9cd2c1707d025a925190f

<main class="product-section">
    <h1>Tots els productes</h1>
    <section class="product-flex">
        <?php
        foreach ($productos as $producto):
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

                <form method="post" action="panel_subastador.php">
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