<?php
include '../db.php';

// Definir que la respuesta será en formato JSON
header('Content-Type: application/json');

// Consultar todos los productos de la base de datos
$query = "SELECT id, nombre, precio, imagen, identificador FROM productos";
$result = mysqli_query($conexion, $query);

$productos = [];
// Recorrer los resultados y guardarlos en un arreglo
while ($row = mysqli_fetch_assoc($result)) {
    $productos[] = $row;
}

// Enviar los productos al frontend en formato JSON
echo json_encode($productos);
?>
