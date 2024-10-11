<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subastas</title>
    <link rel="stylesheet" href="../css/panel_venedor.css">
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

    <h1>Tus Productos</h1>

    <main class="container">
        <?php
        // Aquí se simulan los productos. En un entorno real, estos datos vendrían de una base de datos.
        $productos = [
            [
                'nombre' => 'Producto 1',
                'imagen' => 'https://via.placeholder.com/150',
                'desc_corta' => 'Descripción corta del producto 1',
                'desc_larga' => 'Descripción larga del producto 1. Aquí se puede incluir información adicional y detallada.',
                'precio' => '50'
            ],
            [
                'nombre' => 'Producto 2',
                'imagen' => 'https://via.placeholder.com/150',
                'desc_corta' => 'Descripción corta del producto 2',
                'desc_larga' => 'Descripción larga del producto 2. Aquí se puede incluir información adicional y detallada.',
                'precio' => '75'
            ]
        ];

        // Mostrar los productos
        if (empty($productos)) {
            echo '<div class="product-empty">
                    <div class="add-product">
                        <button class="add-button">+</button>
                        <p>No hay productos aún. Añade un nuevo producto para empezar.</p>
                    </div>
                  </div>';
        } else {
            echo '<section class="product-list">';
            foreach ($productos as $producto) {
                echo '<div class="product-card">';
                echo '<h2>' . htmlspecialchars($producto['nombre']) . '</h2>';
                echo '<img src="' . htmlspecialchars($producto['imagen']) . '" alt="Imagen de ' . htmlspecialchars($producto['nombre']) . '">';
                echo '<p class="short-desc">' . htmlspecialchars($producto['desc_corta']) . '</p>';
                echo '<p class="long-desc">' . htmlspecialchars($producto['desc_larga']) . '</p>';
                echo '<p class="price">Precio: €' . htmlspecialchars($producto['precio']) . '</p>';
                echo '</div>';
            }
            echo '</section>';
        }
        ?>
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
