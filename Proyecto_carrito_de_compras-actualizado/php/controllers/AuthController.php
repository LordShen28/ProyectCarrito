<?php
session_start();
include '../db.php';
include '../models/Usuario.php';

$usuarioModel = new Usuario($conexion);

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Lógica de Inicio de Sesión
    if ($action == 'login') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Buscar si el correo existe en la base de datos
        $usuario = $usuarioModel->buscarPorEmail($email);

        if ($usuario) {
            // Verificar que la contraseña coincida con el hash encriptado
            if (password_verify($password, $usuario['password'])) {
                $_SESSION['usuario'] = $usuario['nombre'];
                $_SESSION['rol'] = $usuario['rol'];
                header("Location: /Proyecto_carrito_de_compras-actualizado/public/home");
                exit();
            } else {
                echo "<script>alert('Clave incorrecta'); window.location.href='/Proyecto_carrito_de_compras-actualizado/public/auth/login';</script>";
            }
        } else {
            echo "<script>alert('Usuario no encontrado'); window.location.href='/Proyecto_carrito_de_compras-actualizado/public/auth/login';</script>";
        }
    // 2. Lógica de Registro de Usuario
    } elseif ($action == 'register') {
        $nombre = $_POST['fullname'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if ($usuarioModel->registrar($nombre, $email, $password)) {
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Registro Exitoso</title>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <style>body { background-color: #f3f4f6; font-family: sans-serif; }</style>
            </head>
            <body>
                <script>
                    Swal.fire({
                        title: '¡Registro exitoso!',
                        text: 'Tu cuenta ha sido creada correctamente. Ahora puedes iniciar sesión.',
                        icon: 'success',
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'Ir a iniciar sesión'
                    }).then(() => {
                        window.location.href = '/Proyecto_carrito_de_compras-actualizado/public/auth/login';
                    });
                </script>
            </body>
            </html>";
        } else {
            echo "Error: " . mysqli_error($conexion);
        }
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "GET") {
    // 3. Devolver el estado de sesión actual (para el navbar y permisos)
    if ($action == 'status') {
        header('Content-Type: application/json');
        if (isset($_SESSION['usuario'])) {
            echo json_encode(['logged_in' => true, 'user' => $_SESSION['usuario'], 'rol' => $_SESSION['rol']]);
        } else {
            echo json_encode(['logged_in' => false]);
        }
    // 4. Cerrar la sesión del usuario
    } elseif ($action == 'logout') {
        session_destroy();
        if (isset($_GET['ajax']) && $_GET['ajax'] == 'true') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
        } else {
            header("Location: /Proyecto_carrito_de_compras-actualizado/public/home");
        }
        exit();
    }
}
?>
