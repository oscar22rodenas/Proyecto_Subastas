<?php
require_once '../controllers/VenedorController.php';
session_start();

$messages = []; // Inicializar los mensajes como un array vacío

// Verificar si el usuario ha iniciado sesión y es un vendedor
if (isset($_SESSION['loggedin']) && $_SESSION['rol'] == 'venedor') {
    $venedorId = $_SESSION['user_id']; // Obtener el ID del vendedor actual desde la sesión
    $venedorController = new VenedorController();
}
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deal Cash</title>
    <link rel="stylesheet" href="../../assets/css/header.css">
    <link rel="stylesheet" href="../../assets/css/index.css">
    <link rel="stylesheet" href="../../assets/css/footer.css">
    <link rel="icon" href="../../assets/img/logo_deal_cash.png" type="image/png">
</head>

<body>

    <?php include 'header.php'; ?>

    <main>
        <section class="main-section">
            <div class="main-image">
                <img src="image-placeholder.png" alt="Imagen principal">
            </div>
            <h1>Benvingut a DealCash</h1>
            <p>Ens complau presentar-te DealCash, una plataforma en línia dedicada a la compra i venda d'articles a través de subhastes físiques de petit format. Aquí, tant subhastadors com compradors trobaran un espai dinàmic i accessible per gestionar els seus productes i participar activament en emocionants subhastes.</p>
        </section>

        <section class="secondary-section">
            <h2>Participa fàcilment en les nostres subhastes</h2>
            <div class="secondary-content">
                <p>L'objectiu de DealCash és <b>facilitar l'accés a les subhastes</b> per a tothom, ja siguis un venedor experimentat o un entusiasta que busca la seva pròxima oportunitat de compra. La nostra plataforma està dissenyada perquè qualsevol usuari, tant <b>registrat</b> com <b>no registrat</b>, pugui explorar i participar en les subhastes de manera segura i senzilla.</p>
                <div class="secondary-image">
                    <img src="#" alt="Imagen secundaria">
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>