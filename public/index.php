<?php
require_once 'app/controllers/VenedorController.php';
session_start();

$messages = []; // Inicializar los mensajes como un array vacío

// Verificar si el usuario ha iniciado sesión y es un vendedor
if (isset($_SESSION['loggedin']) && $_SESSION['rol'] == 'venedor') {
    $venedorId = $_SESSION['user_id']; // Obtener el ID del vendedor actual desde la sesión
    $venedorController = new VenedorController();
    $messages = $venedorController->getMessagesByVenedor($venedorId); // Obtener los mensajes
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DealCash</title>
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/footer.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <img class="header-logo" src="assets/img/logo_deal_cash.png" alt="Logo">
        </div>
        <ul class="navbar-menu">
            <li><a href="index.php">Inici</a></li>
            <li><a href="app/views/productes.php">Productes</a></li>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                <?php if ($_SESSION['rol'] == 'subhastador'): ?>
                    <li><a href="app/views/panell_subhastador.php">Panell del Subhastador</a></li>
                <?php elseif ($_SESSION['rol'] == 'venedor'): ?>
                    <li><a href="app/views/formulari_producte.php">Pujar Producto</a></li>
                    <li><a href="app/views/panell_venedor.php">Panell del Vendedor</a></li>
                    <li><a href="app/views/missatges.php">Missatges (<?= count($messages) ?>)</a></li>
                <?php endif; ?>
                <li><a href="app/views/logout.php">Tancar Sesión</a></li>
            <?php else: ?>
                <li><a href="app/views/login.php" class="login-button">Inicia Sessió</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Main content -->
    <section class="main-section">
        <div class="main-image">
            <img src="image-placeholder.png" alt="Imagen principal">
        </div>
        <h1>Benvingut a DealCash</h1>
        <p>Ens complau presentar-te DealCash, una plataforma en línia dedicada a la compra i venda d'articles a través de subhastes físiques de petit format. Aquí, tant subhastadors com compradors trobaran un espai dinàmic i accessible per gestionar els seus productes i participar activament en emocionants subhastes.</p>
    </section>

    <section class="secondary-section">
        <h2>Participa fàcilment en les nostres subhastes</h2>
        <div class="secondary-content">
            <p>L'objectiu de DealCash és <b>facilitar l'accés a les subhastes</b> per a tothom, ja siguis un venedor experimentat o un entusiasta que busca la seva pròxima oportunitat de compra. La nostra plataforma està dissenyada perquè qualsevol usuari, tant <b>registrat</b> com <b>no registrat</b>, pugui explorar i participar en les subhastes de manera segura i senzilla.</p>
            <div class="secondary-image">
                <img src="#" alt="Imagen secundaria">
            </div>
        </div>
    </section>

    <!-- Footer -->

    <?php include 'app/views/footer.php'; ?>

</body>

</html>