<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Crear Subhasta</title>
</head>
<body>
<div>
    <form method="POST" action="">
        <label for="dataHora">Data i hora:</label>
        <input type="datetime-local" id="dataHora" name="dataHora" required><br>

        <label for="descripcio">Descripció:</label>
        <textarea id="descripcio" name="descripcio" required></textarea><br>

        <input type="submit" value="Crear subhasta">
    </form>
</div>
</body>
</html>