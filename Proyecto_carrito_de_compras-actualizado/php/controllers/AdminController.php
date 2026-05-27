<?php
session_start();
include '../db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// Permitir obtener la configuración global a cualquier usuario (para pintar los colores y footer)
if ($action == 'get_config') {
    header('Content-Type: application/json');
    $query = "SELECT clave, valor FROM configuracion";
    $result = mysqli_query($conexion, $query);
    $config = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $config[$row['clave']] = $row['valor'];
    }
    echo json_encode($config);
    exit();
}

// Permitir obtener la lista de productos básicos para el panel de administración
if ($action == 'get_products') {
    header('Content-Type: application/json');
    $query = "SELECT id, nombre, precio, stock_actual, imagen FROM productos";
    $result = mysqli_query($conexion, $query);
    $productos = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $productos[] = $row;
    }
    echo json_encode($productos);
    exit();
}

// Proteger acciones de escritura: SOLO ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header('Content-Type: application/json');
    die(json_encode(["error" => "Acceso denegado."]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Actualizar configuración global de diseño
    if ($action == 'update_config') {
        $primary = mysqli_real_escape_string($conexion, $_POST['primary_color']);
        $bg = mysqli_real_escape_string($conexion, $_POST['bg_color']);
        $footer = mysqli_real_escape_string($conexion, $_POST['footer_text']);

        mysqli_query($conexion, "UPDATE configuracion SET valor = '$primary' WHERE clave = 'primary_color'");
        mysqli_query($conexion, "UPDATE configuracion SET valor = '$bg' WHERE clave = 'bg_color'");
        mysqli_query($conexion, "UPDATE configuracion SET valor = '$footer' WHERE clave = 'footer_text'");

        echo json_encode(["success" => true]);
        exit();
    }
    // Actualizar nombre y/o URL de imagen de un producto específico
    elseif ($action == 'update_product_name') {
        $id = (int)$_POST['id'];
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $imagen = isset($_POST['imagen']) ? mysqli_real_escape_string($conexion, $_POST['imagen']) : '';
        
        if ($imagen) {
            $query = "UPDATE productos SET nombre = '$nombre', imagen = '$imagen' WHERE id = $id";
        } else {
            $query = "UPDATE productos SET nombre = '$nombre' WHERE id = $id";
        }
        
        if(mysqli_query($conexion, $query)) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => mysqli_error($conexion)]);
        }
        exit();
    }
}
?>
