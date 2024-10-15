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
                <a href="#" class="sign-in">Iniciar Sesión</a>
                <button class="sign-up product-button">Regístrate</button>
            </div>
        </div>
    </header>

    <h1>Tus Productos</h1>

    <main class="container">
        <?php
        // Incluir el archivo de conexión a la base de datos
        include  '../src/db_connection.php';

        // Consulta para obtener los productos del vendedor actual
        try {
            // Consulta para obtener los productos del vendedor actual
            $query = "SELECT nom, foto, descripcio_curta, descripcio_llarga, preu FROM producte";
            $pdo = new PDO('mysql:host=localhost;dbname=deal_cash', 'username', 'password');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);        
            $stmt = $pdo->prepare($query);
            $stmt->execute();
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                    echo '<h2>' . htmlspecialchars($producto['nom']) . '</h2>';
                    echo '<img src="' . htmlspecialchars($producto['foto']) . '" alt="Imagen de ' . htmlspecialchars($producto['nom']) . '">';
                    echo '<p class="short-desc">' . htmlspecialchars($producto['descripcio_curta']) . '</p>';
                    echo '<p class="long-desc">' . htmlspecialchars($producto['descripcio_llarga']) . '</p>';
                    echo '<p class="price">Precio: €' . htmlspecialchars($producto['preu']) . '</p>';
                    echo '</div>';
                }
                echo '</section>';
            }
        } catch (PDOException $e) {
            echo "Error en la conexión: " . $e->getMessage();
        } 
        ?>
    </main>

    <footer class="footer">
        <div class="footer-section">
            <ul>
                <li>Privacitat</li>
                <li>Termes d'ús</li>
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
