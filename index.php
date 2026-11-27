<?php
$nombre_sitio = "FoodExpress";
$titulo_pagina = "FoodExpress - Inicio";
$descripcion = "El sabor que mereces, a un clic de distancia.";
require_once "includes/header.php";
?>

<section class="hero">
    <h1>Una experiencia deliciosa</h1>
    <p>
        <?php echo $descripcion; ?>
        Descubre nuestros sabores y disfruta de una experiencia gastronómica especial.
    </p>
    <a href="menu.php" class="boton">Explorar menú</a>
</section>

<?php require_once "includes/footer.php"; ?>