
<?php

$servidor = "localhost";
$base_datos = "foodexpress";
$usuario = "root";
$contrasena = "Andres1999"; 

try {

    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$base_datos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $error) {

    die("Error de conexión: " . $error->getMessage());

}

?>
