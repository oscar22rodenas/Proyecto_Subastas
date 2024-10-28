<?php
session_start();

function estaLogueado() {
    return isset($_SESSION['nom_usuari']);
}

if (!estaLogueado()) {
    header("Location: ../views/login.php");
    exit();
}

require '../config/db_connection.php';
require '../controllers/SubhastadorController.php';

$controller = new SubhastadorController($conn);

$status = isset($_GET['status']) ? $_GET['status'] : 'totes';
$fechaInicio = isset($_GET['fechaInicio']) ? $_GET['fechaInicio'] : '';
$fechaFin = isset($_GET['fechaFin']) ? $_GET['fechaFin'] : '';

$subhastes = $controller->listarSubhastes($status, $fechaInicio, $fechaFin);
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veure Subhastes</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/subhastes.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
    <link rel="icon" href="../../assets/img/favicon.ico" type="image/x-icon">
</head>
<body>

<!-- Header -->
<?php include 'header.php'; ?>

<section class="filter-section-container">
    <div class="column-one">
        <h1>Totes les subhastes</h1>
    </div>
    <div class="column-two">
        <form class="filter-section" method="GET" action="">
            <select id="status" name="status">
                <option value="totes" <?= $status === 'totes' ? 'selected' : '' ?>>Totes</option>
                <option value="obertes" <?= $status === 'obertes' ? 'selected' : '' ?>>Obertes</option>
                <option value="tancades" <?= $status === 'tancades' ? 'selected' : '' ?>>Tancades</option>
            </select>

            <label for="fechaInicio">Data Inici:</label>
            <input type="date" id="fechaInicio" name="fechaInicio" value="<?= htmlspecialchars($fechaInicio) ?>">

            <label for="fechaFin">Data Fi:</label>
            <input type="date" id="fechaFin" name="fechaFin" value="<?= htmlspecialchars($fechaFin) ?>">

            <button type="submit">Aplicar Filtres</button>
        </form>
    </div>
</section>

<main class="products-section">
    <table class="product-table">
        <thead>
        <tr>
            <th>Data i Hora</th>
            <th>Descripció</th>
            <th>Percentatge</th>
            <th>Productes</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!empty($subhastes)): ?>
            <?php foreach ($subhastes as $subhasta): ?>
                <?php
                $subhastaAmbProductes = $controller->mostrarSubhastaAmbProductes($subhasta['id_subhasta']);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($subhasta['data_hora'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($subhasta['descripcio'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($subhasta['percentatge'] ?? ''); ?></td>
                    <td>
                        <?php if (!empty($subhastaAmbProductes['productes'])): ?>
                            <ul>
                                <?php foreach ($subhastaAmbProductes['productes'] as $producte): ?>
                                    <li><?php echo htmlspecialchars($producte['nom'] ?? 'Sin nombre'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            No hi ha productes assignats
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No hi ha subhastes disponibles</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>

<!-- Footer -->
<?php include 'footer.php'; ?>

</body>
</html>