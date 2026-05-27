<?php
class CatalogoController extends Controller {
    public function index() {
        $this->view('catalogo/index', ['currentPage' => 'catalogo']);
    }
}
?>
