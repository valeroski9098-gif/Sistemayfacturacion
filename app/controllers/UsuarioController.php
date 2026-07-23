<?php
require_once __DIR__.'/BaseController.php';
class UsuarioController extends BaseController {
    private Usuario $model;
    public function __construct(){ $this->model = new Usuario(); }
    public function index(){ $this->requireAdmin(); $usuarios=$this->model->all(); require __DIR__.'/../views/usuarios/index.php'; }
    public function create(){ $this->requireAdmin(); $usuario=null; require __DIR__.'/../views/usuarios/form.php'; }
    public function store(){ $this->requireAdmin(); $this->model->create($_POST); header('Location: index.php?controller=usuarios&action=index'); }
    public function edit(){ $this->requireAdmin(); $usuario=$this->model->find($_GET['id']); require __DIR__.'/../views/usuarios/form.php'; }
    public function update(){ $this->requireAdmin(); $this->model->update($_POST['id_usuario'], $_POST); header('Location: index.php?controller=usuarios&action=index'); }
    public function delete(){ $this->requireAdmin(); $this->model->delete($_GET['id']); header('Location: index.php?controller=usuarios&action=index'); }
}
