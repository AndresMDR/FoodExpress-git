<?php
$titulo_pagina = "Menú - FoodExpress";
require_once "includes/header.php";
require_once "config/conexion.php";

$productos = [];
$error_menu = "";

try {
    $stmt = $conexion->prepare(
        "SELECT id, nombre, descripcion, precio, imagen
         FROM productos
         WHERE activo = 1
         ORDER BY id ASC"
    );
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_menu = "No se pudieron cargar los productos: " . $e->getMessage();
}
?>

<section class="contenedor-menu">
    <div class="titulo-menu">
        <h1>Nuestro Menú</h1>
        <p>Elige tus platos favoritos y agrégalos al carrito</p>
    </div>

    <?php if ($error_menu !== ""): ?>
        <div class="alerta-carrito"><?php echo htmlspecialchars($error_menu); ?></div>
    <?php elseif (empty($productos)): ?>
        <div class="carrito-vacio">
            <p>No hay productos disponibles por el momento.</p>
        </div>
    <?php else: ?>
        <div class="productos">
            <?php foreach ($productos as $prod): ?>
                <article class="tarjeta-producto">
                    <div class="imagen-producto">
                        <?php echo htmlspecialchars($prod["imagen"] ?: "🍽️"); ?>
                    </div>
                    <div class="informacion-producto">
                        <h2><?php echo htmlspecialchars($prod["nombre"]); ?></h2>
                        <p><?php echo htmlspecialchars($prod["descripcion"]); ?></p>
                        <div class="precio">$<?php echo number_format((float) $prod["precio"], 0, ',', '.'); ?></div>

                        <form action="carrito.php" method="POST">
                            <input type="hidden" name="accion" value="agregar">
                            <input type="hidden" name="id" value="<?php echo (int) $prod["id"]; ?>">
                            <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($prod["nombre"]); ?>">
                            <input type="hidden" name="precio" value="<?php echo (float) $prod["precio"]; ?>">
                            <button type="submit" class="boton">Agregar al carrito</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once "includes/footer.php"; ?>