<?php
session_start();

function estaLogueado() {
    return isset($_SESSION['nom_usuari']);
}

function esSubhastador() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'subhastador';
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

// Manejo de cambio de estado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && esSubhastador()) {
    $subhastaId = $_POST['subhastaId'];
    $nuevoEstado = $_POST['nuevoEstado'];
    $controller->cambiarEstadoSubhasta($subhastaId, $nuevoEstado);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                <!-- Añadir la nueva opción para las subhastes iniciades -->
                <option value="iniciades" <?= $status === 'iniciades' ? 'selected' : '' ?>>Iniciades</option>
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
            <?php if (esSubhastador()): ?>
                <th>Accions</th>
            <?php endif; ?>
            <th>Estat</th>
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
                    <?php if (esSubhastador()): ?>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="subhastaId" value="<?php echo htmlspecialchars($subhasta['id_subhasta']); ?>">
                                <?php if ($subhasta['estat'] !== 'iniciada'): ?>
                                    <button type="submit" name="nuevoEstado" value="iniciada" class="btn-start">
                                        Iniciar
                                    </button>
                                <?php endif; ?>
                                <button type="submit" name="nuevoEstado" value="oberta" class="btn-tick">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button type="submit" name="nuevoEstado" value="tancada" class="btn-cross">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </td>
                    <?php endif; ?>
                    <td><?php echo htmlspecialchars($subhasta['estat'] ?? ''); ?></td>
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
                <td colspan="6">No hi ha subhastes disponibles</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>

<!-- Footer -->
<?php include 'footer.php'; ?>

</body>
</html>