<?php
class BaseController {
    protected function requireLogin(): void {
        if (!isset($_SESSION['user'])) { header('Location: index.php?controller=auth&action=login'); exit; }
    }
    protected function requireAdmin(): void {
        $this->requireLogin();
        if ($_SESSION['user']['cargo'] !== 'ADMINISTRADOR') { exit('Acceso denegado. Solo administrador.'); }
    }
}
