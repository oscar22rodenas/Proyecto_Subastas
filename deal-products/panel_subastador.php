<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subastas</title>
    <link rel="stylesheet" href="../css/panel_subastador.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../imgs/favicon.ico">
</head>

<body>
    <header class="header-home">
        <div class="nav-container">
            <img class="logo" src="imgs/logo_deal_cash.png" alt="Logo">
            <nav class="items">
                <a href="index.php">Pagina Principal</a>
                <a href="/pages/productes.php">Productes</a>
            </nav>
            <div class="auth-container">
                <a href="#" class="sign-in">Iniciar Sesió</a>
                <button class="sign-up product-button">Regístrate</button>
            </div>
        </div>
    </header>

    <h1>Tots els productes</h1>

    <main class="container">
        <div class="filter-section">
            <button class="filter-button">Filtre ▼</button>
        </div>
        
        <section class="product-grid">
            <?php
            // Simulación de productos con diferentes estados
            $productos = [
                [
                    'estado' => 'Pendent',
                    'descripcion' => 'Producte dem.',
                    'nombre' => 'Example Product',
                    'desc_corta' => 'Descripció curta',
                    'precio' => '50',
                    'class' => 'pending'
                ],
                [
                    'estado' => 'Validat',
                    'descripcion' => 'Producte validat',
                    'nombre' => 'Valid Product',
                    'desc_corta' => 'Descripció validada',
                    'precio' => '75',
                    'class' => 'validated'
                ],
                [
                    'estado' => 'Rebutjat',
                    'descripcion' => 'Producte rebutjat',
                    'nombre' => 'Rejected Product',
                    'desc_corta' => 'Descripció rebutjada',
                    'precio' => '60',
                    'class' => 'rejected'
                ],
                [
                    'estado' => 'Assignat',
                    'descripcion' => 'Producte assignat',
                    'nombre' => 'Assigned Product',
                    'desc_corta' => 'Descripció assignada',
                    'precio' => '80',
                    'class' => 'assigned'
                ],
                [
                    'estado' => 'Venut',
                    'descripcion' => 'Producte venut',
                    'nombre' => 'Sold Product',
                    'desc_corta' => 'Descripció venuda',
                    'precio' => '100',
                    'class' => 'sold'
                ]
            ];

            // Iterar sobre los productos y mostrarlos en la página
            foreach ($productos as $producto) {
                echo '<div class="product-card ' . htmlspecialchars($producto['class']) . '">';
                echo '<h2>' . htmlspecialchars($producto['estado']) . '</h2>';
                echo '<p>' . htmlspecialchars($producto['descripcion']) . '</p>';
                echo '<p>Nom: ' . htmlspecialchars($producto['nombre']) . '</p>';
                echo '<p>' . htmlspecialchars($producto['desc_corta']) . '</p>';
                echo '<p>Preu: €' . htmlspecialchars($producto['precio']) . '</p>';
                echo '</div>';
            }
            ?>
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
            <img class="footer-logo" src="imgs/logo_deal_cash.png" alt="Footer logo">
        </div>
    </footer>
</body>

</html>
