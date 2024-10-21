<?php
require_once '../controllers/VenedorController.php';
session_start();

// Verificar si el usuario ha iniciado sesión y es un vendedor
if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'venedor') {
    header('Location: ../../index.php');
    exit;
}

$venedorId = $_SESSION['user_id']; // Obtener el ID del vendedor actual desde la sesión
$venedorController = new VenedorController();
$messages = $venedorController->getMessagesByVendedor($venedorId);
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missatges del Venedor</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panell_venedor.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
    <link rel="stylesheet" href="../../assets/css/missatges.css"> <!-- Inclusión del nuevo archivo CSS -->
</head>
<body>
<nav class="navbar">
    <div class="logo">
        <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
    </div>
    <ul class="navbar-menu">
        <li><a href="../../index.php">Inici</a></li>
        <li><a href="productes.php">Productes</a></li>
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['rol'] == 'venedor'): ?>
            <li><a href="formulari_producte.php">Pujar Producte</a></li>
            <li><a href="panell_venedor.php">Panell del Venedor</a></li>
            <li><a href="missatges.php">Missatges (<?= count($messages) ?>)</a></li>
            <li><a href="logout.php">Tancar Sessió</a></li>
        <?php endif; ?>
    </ul>
</nav>

<section class="message-section">
    <h1>Missatges dels Subhastadors</h1>
    <?php if (count($messages) > 0): ?>
        <ul>
            <?php foreach ($messages as $message): ?>
                <!-- Añade clases según el estado del mensaje -->
                <li class="producte-<?= htmlspecialchars($message['estado']); ?>">
                    <strong>Producte:</strong> <?= htmlspecialchars($message['product_name']); ?><br>
                    <strong>Estat:</strong> <?= htmlspecialchars($message['estado']); ?><br>
                    <strong>Missatge:</strong> <?= htmlspecialchars($message['mensaje']); ?><br>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No tens missatges.</p>
    <?php endif; ?>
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