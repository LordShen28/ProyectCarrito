<?php
class OfertasController extends Controller {
    public function index() {
        $this->view('ofertas/index', ['currentPage' => 'ofertas']);
    }
}
?>
