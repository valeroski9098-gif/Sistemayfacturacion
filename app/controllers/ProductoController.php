<?php
require_once __DIR__.'/BaseController.php';
class ProductoController extends BaseController {
    private Producto $model;
    public function __construct(){ $this->model = new Producto(); }
    public function index(){ $this->requireLogin(); $productos=$this->model->all(); require __DIR__.'/../views/productos/index.php'; }
    public function create(){ $this->requireLogin(); $producto=null; require __DIR__.'/../views/productos/form.php'; }
    public function store(){ $this->requireLogin(); $this->model->create($_POST); header('Location: index.php?controller=productos&action=index'); }
    public function edit(){ $this->requireLogin(); $producto=$this->model->find($_GET['id']); require __DIR__.'/../views/productos/form.php'; }
    public function update(){ $this->requireLogin(); $this->model->update($_POST['id_producto'], $_POST); header('Location: index.php?controller=productos&action=index'); }
    public function delete(){ $this->requireLogin(); $this->model->delete($_GET['id']); header('Location: index.php?controller=productos&action=index'); }
}
