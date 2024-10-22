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
</head>

<body>
    <div>
        <form method="POST" action="CrearSubhastaModel.php">
            <label for="dataHora">Data i hora:</label>
            <input type="datetime-local" id="dataHora" name="dataHora" required><br>

            <label for="descripcio">Descripció:</label>
            <textarea id="descripcio" name="descripcio" required></textarea><br>

            <input type="submit" value="Crear subhasta">
        </form>
    </div>
</body>

</html>