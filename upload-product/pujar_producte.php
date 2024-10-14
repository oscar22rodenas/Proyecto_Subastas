<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crea un Nou Producte</title>
    <link rel="icon" type="image/x-icon" href="../imgs/favicon.ico">
    <link rel="stylesheet" href="../css/pujar_producte.css">
</head>

<body class="background_of_my_body">
<header class="header-home">
        <div class="nav-container">
            <img class="logo" src="imgs/logo_deal_cash.png" alt="Logo">
            <nav class="items">
                <a href="index.html">Pagina Principal</a>
                <a href="/pages/productes.html">Productes</a>
            </nav>
            <div class="auth-container">
                <a href="#" class="sign-in">Iniciar Sesió</a>
                <button class="sign-up product-button">Regístrate</button>
            </div>
        </div>
    </header>
    <div class="super-div">
        <div class="formulari">
            <form method="post" action="" enctype="multipart/form-data">
                <h2>Omple els Següents Camps</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom_producte">Nom</label>
                        <input type="text" name="nom_producte" id="nom_producte" required>
                    </div>
                    <div class="form-group">
                        <label for="descripcio_curta">Descripció Curta</label>
                        <input type="text" name="descripcio_curta" id="descripcio_curta" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="fileInput">Selecciona la Imatge</label>
                    <input type="file" name="imatge" id="fileInput" required>
                    <div class="image-preview">
                        <img id="preview" src="" alt="Previsualització de la imatge">
                    </div>
                </div>
                <div class="form-group">
                    <label for="descripcio_llarga">Descripció Llarga</label>
                    <textarea name="descripcio_llarga" id="descripcio_llarga" required></textarea>
                </div>
                <div class="form-group">
                    <label for="preu">Preu</label>
                    <input type="number" name="preu" id="preu" required min="0">
                </div>
                <div class="form-group">
                    <label for="observacions">Observacions</label>
                    <textarea name="observacions" id="observacions"></textarea>
                </div>
                <div class="form-group">
                    <input type="submit" value="Publicar Producte" class="submit-btn">
                </div>
            </form>

            <?php
            // Procesar el formulario
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                include 'db_connection.php';  // Conexión a la base de datos

                $nom_producte = htmlspecialchars($_POST['nom_producte']);
                $descripcio_curta = htmlspecialchars($_POST['descripcio_curta']);
                $descripcio_llarga = htmlspecialchars($_POST['descripcio_llarga']);
                $preu = filter_var($_POST['preu'], FILTER_VALIDATE_FLOAT);
                $observacions = htmlspecialchars($_POST['observacions']);

                // Validar el precio
                if ($preu === false) {
                    echo "<p style='color:red;'>El preu no és vàlid.</p>";
                } else {
                    // Procesar la imagen
                    if (isset($_FILES['imatge']) && $_FILES['imatge']['error'] == 0) {
                        $imatge = $_FILES['imatge'];
                        $target_dir = "uploads/";
                        $target_file = $target_dir . basename($imatge["name"]);
                        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                        // Comprobar si el archivo es una imagen
                        $check = getimagesize($imatge["tmp_name"]);
                        if ($check !== false) {
                            // Verificar si el directorio existe
                            if (!is_dir($target_dir)) {
                                mkdir($target_dir, 0777, true);
                            }

                            // Intentar mover la imagen al directorio de destino
                            if (move_uploaded_file($imatge["tmp_name"], $target_file)) {
                                try {
                                    // Insertar datos en la base de datos
                                    $sql = "INSERT INTO producte (nom, descripcio_curta, descripcio_llarga, preu, observacions, imatge)
                                            VALUES (:nom, :descripcio_curta, :descripcio_llarga, :preu, :observacions, :imatge)";
                                    $stmt = $pdo->prepare($sql);
                                    $stmt->execute([
                                        ':nom' => $nom_producte,
                                        ':descripcio_curta' => $descripcio_curta,
                                        ':descripcio_llarga' => $descripcio_llarga,
                                        ':preu' => $preu,
                                        ':observacions' => $observacions,
                                        ':imatge' => $target_file
                                    ]);

                                    echo "<p>El producte '$nom_producte' ha estat publicat correctament!</p>";
                                } catch (PDOException $e) {
                                    echo "<p style='color:red;'>Error en la base de dades: " . $e->getMessage() . "</p>";
                                }
                            } else {
                                echo "<p style='color:red;'>Error al carregar la imatge.</p>";
                            }
                        } else {
                            echo "<p style='color:red;'>El fitxer seleccionat no és una imatge.</p>";
                        }
                    } else {
                        echo "<p style='color:red;'>No s'ha seleccionat cap imatge.</p>";
                    }
                }
            }
            ?>
        </div>
    </div>
    <footer class="footer">
        <div class="footer-section">
            <ul>
                <li>Privacitat</li>
                <li>Termes d'us</li>
                <li>Preferencia de Cookies</li>
            </ul>
        </div>
        <div class="footer-section">
            <ul>
                <li>Óscar Ródenas Luján</li>
                <li>Fernando Viedma Maza</li>
                <li>Pau Aranda Minguet</li>
            </ul>
        </div>
        <div class="footer-section">
            <img class="footer-logo" src="imgs/logo_deal_cash.png" alt="Footer logo">
        </div>
    </footer>
    <script>
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('preview');

        fileInput.addEventListener('change', (event) => {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                
                reader.onload = (e) => {
                    preview.src = e.target.result;
                };

                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
