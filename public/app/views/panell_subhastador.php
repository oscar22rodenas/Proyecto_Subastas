<?php 
require_once '../controllers/SubhastadorController.php';
require_once '../config/db_connection.php';
require_once '../controllers/ordenar_productes.php';
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['rol'] !== 'subhastador') {
    header('Location: ../../index.php');
    exit;
}

$subhastadorController = new SubhastadorController($conn);

$estadoFiltro = isset($_POST['estatFilter']) ? $_POST['estatFilter'] : '';

$order = isset($_GET['order']) ? $_GET['order'] : '';
$direction = isset($_GET['direction']) ? $_GET['direction'] : 'asc';

$products = $subhastadorController->getProductsUserName($estadoFiltro);

// Añadir el número de "Me gusta" a cada producto
foreach ($products as &$producto) {
    $producto['likes'] = $subhastadorController->getLikesCount($producto['id_producte']);
}

// Ordenar los productos según el criterio seleccionado (precio o me gusta)
$products = ordenarProductos($products, $order, $direction);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['product_id'], $_POST['new_state'], $_POST['message'])) {
        $subhastadorController->updateProductState($_POST['product_id'], $_POST['new_state'], $_POST['message']);
    }
    if (isset($_POST['product_id'], $_POST['descripcio_llarga'], $_POST['descripcio_curta'])) {
        $subhastadorController->updateProductDescriptions($_POST['product_id'], $_POST['descripcio_llarga'], $_POST['descripcio_curta']);
    }
    header('Location: panell_subhastador.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panell subhastador</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/panell_subhastador.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <section class="filter-section-container">
        <div class="column-one">
            <h1>Tots els productes</h1>
        </div>
        <div class="column-two">
            <form class="filter-section" method="POST" action="panell_subhastador.php">
                <select id="estatFilter" name="estatFilter">
                    <option value="">Filtrar per estat</option>
                    <option value="validat" <?= $estadoFiltro === 'validat' ? 'selected' : ''; ?>>Validat</option>
                    <option value="rebutjat" <?= $estadoFiltro === 'rebutjat' ? 'selected' : ''; ?>>Rebutjat</option>
                    <option value="assignat" <?= $estadoFiltro === 'assignat' ? 'selected' : ''; ?>>Asignat</option>
                    <option value="pendent" <?= $estadoFiltro === 'pendent' ? 'selected' : ''; ?>>Pendent</option>
                </select>
                <button type="submit">Aplicar Filtres</button>
            </form>
        </div>
    </section>

    <main class="products-section">
        <table class="product-table">
            <thead>
                <tr>
                    <th>Imatge</th>
                    <th>Estat</th>
                    <th>Nom</th>
                    <th class="order-filter">Preu
                        <?php if ($order === 'price' && $direction === 'asc'): ?>
                            <a class="order-filter-button" href="?order=price&direction=desc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↓</a>
                        <?php elseif ($order === 'price' && $direction === 'desc'): ?>
                            <a class="order-filter-button" href="?order=price&direction=asc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↑</a>
                        <?php else: ?>
                            <a class="order-filter-button" href="?order=price&direction=asc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↑</a>
                            <a class="order-filter-button" href="?order=price&direction=desc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↓</a>
                        <?php endif; ?>
                    </th>
                    <th>Pujat per</th>
                    <th class="order-filter">Me gusta
                        <?php if ($order === 'likes' && $direction === 'asc'): ?>
                            <a href="?order=likes&direction=desc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↓</a>
                        <?php elseif ($order === 'likes' && $direction === 'desc'): ?>
                            <a href="?order=likes&direction=asc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↑</a>
                        <?php else: ?>
                            <a href="?order=likes&direction=asc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↑</a>
                            <a href="?order=likes&direction=desc&estatFilter=<?= htmlspecialchars($estadoFiltro); ?>">↓</a>
                        <?php endif; ?>
                    </th>
                    <th>Descripció Llarga</th>
                    <th>Descripció Curta</th>
                    <th>Nou Estat</th>
                    <th>Missatge</th>
                    <th>Acció</th>
                    <!-- Nueva columna de Subastas -->
                    <th>Subastas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $producto): ?>
                    <tr>
                        <td>
                            <img src="<?= isset($producto['imatge']) && !is_null($producto['imatge']) ? htmlspecialchars($producto['imatge']) : '../../assets/img/default_image.png'; ?>" alt="Imatge del producte">
                        </td>
                        <td><?= htmlspecialchars($producto['estat']); ?></td>
                        <td><?= htmlspecialchars($producto['nom']); ?></td>
                        <td>€<?= htmlspecialchars($producto['preu']); ?></td>
                        <td><?= htmlspecialchars($producto['nom_usuari']); ?></td>
                        <td><?= htmlspecialchars($producto['likes']); ?></td> <!-- Mostrando los "Me gusta" -->
                        <td>
                            <textarea name="descripcio_llarga" class="expandable"><?= htmlspecialchars($producto['descripcio_llarga'] ?? ''); ?></textarea>
                        </td>
                        <td>
                            <textarea name="descripcio_curta" class="expandable"><?= htmlspecialchars($producto['descripcio_curta'] ?? ''); ?></textarea>
                        </td>
                        <td>
                            <form method="post" action="panell_subhastador.php">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($producto['id_producte']); ?>">
                                <select name="new_state" required>
                                    <option value="validat" <?= $producto['estat'] === 'validat' ? 'selected' : ''; ?>>Validat</option>
                                    <option value="rebutjat" <?= $producto['estat'] === 'rebutjat' ? 'selected' : ''; ?>>Rebutjat</option>
                                    <option value="assignat" <?= $producto['estat'] === 'assignat' ? 'selected' : ''; ?>>Assignat</option>
                                    <option value="venut" <?= $producto['estat'] === 'venut' ? 'selected' : ''; ?>>Venut</option>
                                </select>
                        </td>
                        <td>
                            <textarea name="message" placeholder="Escriu un missatge al venedor (opcional)" class="expandable"></textarea>
                        </td>
                        <td>
                            <button type="submit" class="<?= strtolower(htmlspecialchars($producto['estat'])); ?>">Actualitzar</button>
                            </form>
                        </td>
                        <!-- Nueva columna para Subastas: Solo muestra el desplegable si el estado es 'validat' -->
                        <td>
                            <?php if ($producto['estat'] === 'validat'): ?>
                                <select name="subasta">
                                    <!-- Aquí irían las opciones de subastas -->
                                    <!--<option value="subasta1">Subasta 1</option>
                                    <option value="subasta2">Subasta 2</option>
                                    <option value="subasta3">Subasta 3</option> -->
                                </select>
                            <?php else: ?>
                                No disponible
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>
