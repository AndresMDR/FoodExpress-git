<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nombre_sitio = $nombre_sitio ?? "FoodExpress";
$titulo_pagina = $titulo_pagina ?? $nombre_sitio;

// Contar total de unidades en el carrito
$cantidad_carrito = 0;
if (!empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $cantidad_carrito += $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina); ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header>
        <div class="logo">
            <?php echo htmlspecialchars($nombre_sitio); ?>
        </div>

        <nav>
            <a href="index.php">Inicio</a>
            <a href="menu.php">Menú</a>
            <a href="carrito.php">Carrito (<?php echo $cantidad_carrito; ?>)</a>
        </nav>
    </header>

    <main>