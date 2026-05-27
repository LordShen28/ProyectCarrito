<?php
session_start();
require_once '../config/Conexion.php';
require_once '../core/Controller.php';
require_once '../core/Router.php';

$url = isset($_GET['url']) ? $_GET['url'] : 'home';
$router = new Router();
$router->route($url);
?>
