<?php
session_start();

// Esta función comprobará si el usuario está logueado y es un subhastador
function esSubhastador()
{
    return isset($_SESSION['rol']) && $_SESSION['rol'] == 'subhastador';
}

// Redirigir al usuario a la página de login si no está logueado como subhastador
if (!esSubhastador()) {
    header("Location: ../views/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Crear Subhasta</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/subhasta_form.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
</head>

<body>
<div>
    <?php include 'header.php'; ?>
        <h1 class="titol-seccio-formulari">Crear Subhasta</h1>
        <main class="formulari">
<section class="seccio-formulari">
    <form method="POST" action="CrearSubhastaModel.php" class="formulari">
        <label for="dataHora">Data i hora:</label>
        <input type="datetime-local" id="dataHora" name="dataHora" required><br>
                
        <label for="descripcio">Descripció:</label>
        <textarea id="descripcio" name="descripcio" rows="4" required></textarea><br>
        
        <input type="submit" value="Crear subhasta" class="boto-enviar">
    </form>
</section>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</body>

</html>
