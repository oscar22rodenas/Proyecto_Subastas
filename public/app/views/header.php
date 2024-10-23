<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="main-header">
    <div class="logo">
        <a href="index.php">
            <img class="header-logo" src="../../assets/img/logo_deal_cash.png" alt="Logo">
        </a>
    </div>
    <div class="title">
        <h2>Deal Cash</h2>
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
                    <li><a href="missatges.php">Missatges (<?= isset($messages) ? count($messages) : 0 ?>)</a></li>
                <?php endif; ?>
            <?php endif; ?>
            <div class="auth">
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']): ?>
                    <a href="logout.php" class="logout-button">Tancar Sessió</a>
                <?php else: ?>
                    <a href="login.php" class="login-button">Inicia Sessió</a>
                <?php endif; ?>
            </div>
        </ul>
    </nav>
</header>