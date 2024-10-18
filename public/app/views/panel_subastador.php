<?php
require_once '../controllers/SubastaController.php';
session_start();

// Verificar si el usuario ha iniciado sesión y es un subastador
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'subhastador') {
    header('Location: ../../public/index.php');
    exit;
}

$subastaController = new SubastaController($conn);
$products = $subastaController->getProductsUserName();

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
    <title>Panell subhastador</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panel_subastador.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">

</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
            <li><a href="../../public/index.php">Home</a></li>
            <li><a href="productes.php">Productes</a></li>
        </ul>
    </nav>

    <section class="products-section">
        <h1>Tots els productes</h1>
        <section class="product-flex">
            <?php foreach ($products as $product): 
                $estadoClase = strtolower(htmlspecialchars($product['estat']));
            ?>
                <div class="product-card <?= $estadoClase; ?>">
                    <div class="product-info">
                        <p><?= htmlspecialchars($product['estat']); ?></p>
                        <p>Producte de <?= htmlspecialchars($product['nom_usuari']); ?></p>
                    </div>
                    <div class="product-image">  
                        <img src="<?= $product['foto']; ?>" alt="<?= $product['nom']; ?>">
                    </div>
                    <h2><?= htmlspecialchars($product['nom']); ?></h2>
                    <p><?= htmlspecialchars($product['descripcio_curta']); ?></p>
                    <p><?= htmlspecialchars($product['descripcio_llarga']); ?></p>
                    <p id="preu">Preu: <?= htmlspecialchars($product['preu']); ?>€</p>

                    <form method="post" action="panel_subastador.php">
                        <input type="hidden" name="product_id" value="<?= $product['id_producte']; ?>">
                        <select name="new_state">
                        <option value="pendent" <?= $product['estat'] === 'pendent' ? 'selected' : ''; ?>>Pendent</option>
                            <option value="validat" <?= $product['estat'] === 'validat' ? 'selected' : ''; ?>>Validar</option>
                            <option value="rebutjat" <?= $product['estat'] === 'rebutjat' ? 'selected' : ''; ?>>Rechazar</option>
                            <option value="assignat" <?= $product['estat'] === 'assignat' ? 'selected' : ''; ?>>Asignar</option>
                            <option value="venut" <?= $product['estat'] === 'venut' ? 'selected' : ''; ?>>Vender</option>
                        </select>
                        <button type="submit">Actualizar Estado</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </section>
    </section>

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