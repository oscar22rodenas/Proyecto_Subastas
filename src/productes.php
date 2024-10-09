<?php
// Conexión a la base de datos
$dsn = 'mysql:host=127.0.0.1;port=3307;dbname=deal_cash;charset=utf8';
$username = 'vagrant';
$password = 'abc.123';

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Variables para filtros
    $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
    $priceFilter = isset($_GET['price']) ? $_GET['price'] : '';

    // Consulta base
    $query = "SELECT * FROM producte WHERE 1=1";

    // Filtro de búsqueda por nombre
    if ($searchTerm !== '') {
        $query .= " AND LOWER(nom) LIKE :searchTerm";
    }

    // Filtro por rango de precios
    if ($priceFilter !== '') {
        [$minPrice, $maxPrice] = explode('-', $priceFilter);
        $query .= " AND preu BETWEEN :minPrice AND :maxPrice";
    }

    // Preparar y ejecutar consulta
    $stmt = $pdo->prepare($query);

    if ($searchTerm !== '') {
        $stmt->bindValue(':searchTerm', '%' . strtolower($searchTerm) . '%');
    }

    if ($priceFilter !== '') {
        $stmt->bindValue(':minPrice', (int)$minPrice, PDO::PARAM_INT);
        $stmt->bindValue(':maxPrice', (int)$maxPrice, PDO::PARAM_INT);
    }

    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error en la conexión: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productes</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="products-section">
        <h1 class="title-principal">Productes</h1>
        
        <!-- Barra de búsqueda -->
        <form method="GET" action="productes.php">
            <input type="text" id="searchBar" name="search" placeholder="Buscar productes..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            
            <!-- Filtre de preus -->
            <div class="filters">
                <label for="priceFilter">Filtrar per preu:</label>
                <select id="priceFilter" name="price" onchange="this.form.submit()">
                    <option value="">Seleccione un paràmetre</option>
                    <option value="0-400" <?php if ($priceFilter === '0-400') echo 'selected'; ?>>0-400</option>
                    <option value="401-800" <?php if ($priceFilter === '401-800') echo 'selected'; ?>>401-800</option>
                    <option value="801-1000" <?php if ($priceFilter === '801-1000') echo 'selected'; ?>>801-1000</option>
                </select>
            </div>

            <button type="submit">Buscar</button>
        </form>

        <h2 class="titol-secundari">Els nostres productes</h2>
        
        <div class="product-grid" id="productGrid">
            <?php if ($products): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product" data-price="<?php echo $product['preu']; ?>">
                        <div class="product-image-placeholder">
                            <img src="../imgs/<?php echo htmlspecialchars($product['foto']); ?>" alt="<?php echo htmlspecialchars($product['nom']); ?>">
                        </div>
                        <h3 class="titol-tercer"><?php echo htmlspecialchars($product['nom']); ?></h3>
                        <p class="cos-principal"><?php echo htmlspecialchars($product['descripcio']); ?></p>
                        <p class="preus-producte">Preu: <?php echo htmlspecialchars($product['preu']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No s'han trobat productes.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-section">
            <ul>
                <li>Privacitat</li>
                <li>Termes d'us</li>
                <li>Preferència de Cookies</li>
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
            <img class="footer-logo" src="../imgs/logo_deal_cash.png" alt="Footer logo">
        </div>
    </footer>
</body>
</html>
