<?php
require_once '../controllers/VenedorController.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$venedorId = $_SESSION['user_id']; // Obtener el ID del vendedor actual desde la sesión
$venedorController = new VenedorController();
$messages = $venedorController->getMessagesByVenedor($venedorId);
?>

<header class="main-header">
    <div class="logo">
        <a href="index.php">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </a>
        <a href="index.php" class="title">
            <h2>Deal Cash</h2>
        </a>
    </div>


    <nav class="navbar">
        <ul class="navbar-menu">
            <li><a href="index.php">Inici</a></li>
            <li><a href="productes.php">Productes</a></li>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                <?php if ($_SESSION['rol'] == 'subhastador'): ?>
                    <li><a href="panell_subhastador.php">Panell del Subhastador</a></li>
                <?php elseif ($_SESSION['rol'] == 'venedor'): ?>
                    <li><a href="formulari_producte.php">Pujar Producte</a></li>
                    <li><a href="panell_venedor.php">Panell del Venedor</a></li>
                    <li><a href="missatges.php">
                            <i class="fa-solid fa-envelope"></i> (<?= isset($messages) ? count($messages) : 0 ?>)</a></li>
                <?php endif; ?>
            <?php endif; ?>
            <div class="auth">
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                    <a href="logout.php" class="logout-button">
                        <i class="fas fa-sign-out-alt"></i> Tancar Sessió
                    </a>
                <?php else: ?>
                    <a href="login.php" class="login-button">
                        <i class="fa-solid fa-right-to-bracket"></i> Inicia Sessió
                    </a>
                <?php endif; ?>
            </div>
        </ul>
    </nav>
</header>

<!-- Incluir el script que carga Font Awesome -->
<script src="../../assets/js/fontawesome.js"></script>