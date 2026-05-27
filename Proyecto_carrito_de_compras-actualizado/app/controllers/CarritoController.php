<?php
class CarritoController extends Controller {
    public function index() {
        $this->view('carrito/index', ['currentPage' => 'carrito']);
    }
}
?>
