<?php
$titulo_pagina = "Carrito - FoodExpress";
require_once "includes/header.php";

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$mensaje = "";

// Agregar producto al carrito (enviado desde menu.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $id = (int) ($_POST['id'] ?? 0);
    $nombre_prod = trim($_POST['nombre'] ?? '');
    $precio = (float) ($_POST['precio'] ?? 0);
    $cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));

    if ($id > 0 && $nombre_prod !== '' && $precio > 0) {
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad'] += $cantidad;
        } else {
            $_SESSION['carrito'][$id] = [
                'id'       => $id,
                'nombre'   => $nombre_prod,
                'precio'   => $precio,
                'cantidad' => $cantidad
            ];
        }
        header("Location: carrito.php?agregado=1");
        exit;
    }
}

// Actualizar cantidad (+ / -)
if (isset($_GET['sumar'])) {
    $id = (int) $_GET['sumar'];
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad']++;
    }
    header("Location: carrito.php");
    exit;
}

if (isset($_GET['restar'])) {
    $id = (int) $_GET['restar'];
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad']--;
        if ($_SESSION['carrito'][$id]['cantidad'] <= 0) {
            unset($_SESSION['carrito'][$id]);
        }
    }
    header("Location: carrito.php");
    exit;
}

// Eliminar un producto
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);
    header("Location: carrito.php");
    exit;
}

// Vaciar carrito
if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    header("Location: carrito.php");
    exit;
}

// Finalizar pedido sencillo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar_pedido'])) {
    if (!empty($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
        $mensaje = "¡Pedido realizado con éxito! Gracias por comprar en FoodExpress.";
    }
}

if (isset($_GET['agregado'])) {
    $mensaje = "Producto agregado al carrito.";
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}
?>

<section class="contenedor-carrito">
    <div class="titulo-menu">
        <h1>Tu Carrito</h1>
        <p>Revisa tus productos antes de confirmar tu pedido</p>
    </div>

    <?php if ($mensaje !== ""): ?>
        <div class="alerta-carrito"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="carrito-vacio">
            <p>Tu carrito está vacío por ahora.</p>
            <a href="menu.php" class="boton">Ir al menú</a>
        </div>
    <?php else: ?>
        <table class="tabla-carrito">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['carrito'] as $item):
                    $subtotal = $item['precio'] * $item['cantidad'];
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                        <td>$<?php echo number_format($item['precio'], 0, ',', '.'); ?></td>
                        <td class="controles-cantidad">
                            <a href="carrito.php?restar=<?php echo $item['id']; ?>" class="btn-mini">-</a>
                            <span><?php echo $item['cantidad']; ?></span>
                            <a href="carrito.php?sumar=<?php echo $item['id']; ?>" class="btn-mini">+</a>
                        </td>
                        <td>$<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                        <td>
                            <a href="carrito.php?eliminar=<?php echo $item['id']; ?>" class="btn-eliminar">Quitar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="resumen-carrito">
            <h2>Total: $<?php echo number_format($total, 0, ',', '.'); ?></h2>
            <div class="acciones-carrito">
                <a href="carrito.php?vaciar=1" class="btn-secundario">Vaciar carrito</a>
                <form method="POST" style="display:inline;">
                    <button type="submit" name="finalizar_pedido" class="boton">Confirmar pedido</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require_once "includes/footer.php"; ?>