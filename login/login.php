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
        <br>
        <div class="formulari">
            <form method="post" action="">
                <h1>Introdueix el teu Usuari i Contrasenya</h1>
                <input type="text" name="nom_complet" id="nom_complet" placeholder="Usuari" required>
                <br>
                <input type="password" name="password" id="password" placeholder="Contrasenya" required>
                <br>
                <input type="submit" value="Inicia Sessió">
            </form>

            <?php
            // Incluir la conexión a la base de datos
            include '../src/db_connection.php';
        
            // Procesamiento del formulario
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nom_complet = htmlspecialchars($_POST['nom_complet']);
                $password = htmlspecialchars($_POST['password']);

                // Consulta para buscar el usuario en la base de datos
                $sql = "SELECT * FROM usuari WHERE nom = :nom_complet AND contrasenya = :password";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':nom_complet', $nom_complet);
                $stmt->bindParam(':password', $password);

                // Ejecutar la consulta
                $stmt->execute();

                // Verificar si se ha encontrado el usuario
                if ($stmt->rowCount() > 0) {
                    echo "<p>Benvingut, $nom_complet!</p>";
                } else {
                    echo "<p style='color:red;'>Usuari o contrasenya incorrectes.</p>";
                }
            }
            ?>
        </div>
    </div>
</body>

</html>