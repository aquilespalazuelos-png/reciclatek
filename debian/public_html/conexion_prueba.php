<?php
$conexion = new mysqli("reciclatek_mysql", "debian", "debian", "debian");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
echo "Si puedes leer esto, sabes leer";
?>
