<?php
require_once 'ProductController.php';

$producteController = new ProductController();
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Llamar al controlador para crear el producto
    $success = $producteController->crearProducte($_POST);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Producto</title>
    <link rel="stylesheet" href="../css/formulari_producte.css">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <!-- Aquí podrías incluir el logo o el nombre de la web -->
    </header>

    <!-- Formulario -->
    <section class="form-section">
        <h1>Omple els Següents Camps:</h1>

        <?php if ($success): ?>
            <p>Producto creado con éxito.</p>
        <?php endif; ?>

        <form action="formulari_producte.php" method="post" enctype="multipart/form-data">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required>

            <label for="descripcio-curta">Descripció Curta</label>
            <input type="text" id="descripcio-curta" name="descripcio-curta" required>

            <label for="imatge">Selecciona la Imatge</label>
            <input type="file" id="imatge" name="imatge" accept="image/*" required>

            <label for="descripcio-llarga">Descripció Llarga</label>
            <input type="text" id="descripcio-llarga" name="descripcio-llarga" required>

            <label for="preu">Preu</label>
            <input type="text" id="preu" name="preu" required>

            <label for="observacions">Observacions</label>
            <input type="text" id="observacions" name="observacions">

            <button type="submit">PUBLICAR PRODUCTE</button>
        </form>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <!-- Aquí podrías incluir enlaces al pie de página -->
    </footer>

</body>
</html>
