<?php
class Controller {
    protected function view($view, $data = []) {
        extract($data);
        
        $base_url = "/Proyecto_carrito_de_compras-actualizado/public/";
        $cssFile = $base_url . "css/{$view}.css";
        $jsFile = $base_url . "js/{$view}.js";
        $globalCss = $base_url . "css/global.css";
        $globalJs = $base_url . "js/components.js";
        $cartJs = $base_url . "js/cart.js";

        if (file_exists('../app/views/layouts/header.php')) {
            require_once '../app/views/layouts/header.php';
        }

        if (file_exists("../app/views/{$view}.php")) {
            require_once "../app/views/{$view}.php";
        } else {
            die("La vista no existe.");
        }

        if (file_exists('../app/views/layouts/footer.php')) {
            require_once '../app/views/layouts/footer.php';
        }
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
?>
