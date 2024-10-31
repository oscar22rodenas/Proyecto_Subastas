<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../controllers/ProductController.php';
require_once '../config/depuracio_config.php';

$productController = new ProductController();

// Inicializar variables de filtrado
$searchValue = '';
$priceFilterValue = '';

// Comprobar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchValue = isset($_POST['searchBar']) ? trim($_POST['searchBar']) : '';
    $priceFilterValue = isset($_POST['priceFilter']) ? $_POST['priceFilter'] : '';
}

// Obtener todos los productos
$products = $productController->getAllProducts(); // Asegúrate de que este método obtenga todos los productos sin paginación

// Filtrar productos
$filteredProducts = array_filter($products, function($product) use ($searchValue, $priceFilterValue) {
    // Normalizar y comprobar nombre del producto
    $productName = strtolower($product['nom']);
    $matchesSearch = empty($searchValue) || strpos($productName, strtolower($searchValue)) !== false;

    // Filtrar por precio
    $price = (float)$product['preu'];
    $priceMatch = true;

    if (!empty($priceFilterValue)) {
        if ($priceFilterValue === '+200') {
            $priceMatch = $price > 200;
        } else {
            list($minPrice, $maxPrice) = explode('-', $priceFilterValue);
            $priceMatch = $price >= (float)$minPrice && $price <= (float)$maxPrice;
        }
    }

    return $matchesSearch && $priceMatch;
});

// Calcular el total de productos filtrados
$totalProducts = count($filteredProducts);

// Devolver resultados
return [
    'products' => $filteredProducts, // Devolver todos los productos filtrados
    'totalProducts' => $totalProducts,
    'searchValue' => $searchValue,
    'priceFilterValue' => $priceFilterValue,
];
?>
