<?php
require "../PHP/conexion.php";
// Recibir la variable enviada desde JavaScript
$nombre = $_POST['nombre'];
$cantidad = $_POST['cantidad'];
$id = $_POST['id'];
$precio_producto = $_POST['precio_producto'];
$precio_total = $_POST['precio_total'];
$fecha_Pedido = $_POST['fecha_Pedido'];

$sql = "INSERT INTO carrito (id_producto, nombre_producto, precio_producto, cantidad_producto, precio_total, fecha_Pedido) VALUES ('$id', '$nombre', $precio_producto, $cantidad, $precio_total, '$fecha_Pedido')";

$conexion->query($sql);

$sql2 = "UPDATE productos
SET cantidad_productos=cantidad_productos-$cantidad
WHERE nombre_producto='$nombre'";

$conexion->query($sql2);

$sql3 = "UPDATE productos
SET activo = CASE WHEN cantidad_productos <= 0 THEN 0 ELSE activo END";

$conexion->query($sql3);
?>
