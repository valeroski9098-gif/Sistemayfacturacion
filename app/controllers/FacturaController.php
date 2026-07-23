<?php
require_once __DIR__.'/BaseController.php';
class FacturaController extends BaseController {
    private Factura $model; private Producto $producto;
    public function __construct(){ $this->model = new Factura(); $this->producto = new Producto(); }
    public function index(){ $this->requireLogin(); $facturas=$this->model->all(); require __DIR__.'/../views/facturas/index.php'; }
    public function create(){ $this->requireLogin(); $productos=$this->producto->all(); require __DIR__.'/../views/facturas/form.php'; }
    public function store(){ $this->requireLogin(); $id=$this->model->create($_POST['cliente'], $_POST['productos'] ?? [], $_POST['cantidades'] ?? []); header('Location: index.php?controller=facturas&action=show&id='.$id); }
    public function show(){ $this->requireLogin(); $factura=$this->model->find($_GET['id']); $detalles=$this->model->details($_GET['id']); require __DIR__.'/../views/facturas/show.php'; }
    public function delete(){ $this->requireLogin(); $this->model->delete($_GET['id']); header('Location: index.php?controller=facturas&action=index'); }
}
