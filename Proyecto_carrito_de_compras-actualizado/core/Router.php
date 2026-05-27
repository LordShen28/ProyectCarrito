<?php
class Router {
    public function route($url) {
        $url = rtrim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $url = explode('/', $url);

        $controllerName = ucfirst($url[0]) . 'Controller';
        $controllerFile = '../app/controllers/' . $controllerName . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();
            
            $method = isset($url[1]) ? $url[1] : 'index';
            if (method_exists($controller, $method)) {
                $params = array_slice($url, 2);
                call_user_func_array([$controller, $method], $params);
            } else {
                echo "Metodo no encontrado: " . $method;
            }
        } else {
            echo "Controlador no encontrado: " . $controllerName;
        }
    }
}
?>
