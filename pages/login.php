<?php
// Conexión a la base de datos
$dsn = 'mysql:host=127.0.0.1;port=3307;dbname=deal_cash;charset=utf8';
$username = 'vagrant';
$password = 'abc.123';
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inicia Sessió</title>
        <link rel="stylesheet" href="../css/login.css">
    </head>
    <body class="background_of_my_body">
    <div class="super-div">
    <h1>Formulari Pau Aranda</h1>
    <div class="formulari">
        <form>
            <input type="text" name="nom_complet" id="nom_complet" required>
        </form>
    </div>
</div>
</body>
</html>