<?php
class AuthController {
    private Usuario $usuario;
    public function __construct(){ $this->usuario = new Usuario(); }
    public function login(): void { require __DIR__ . '/../views/auth/login.php'; }
    public function authenticate(): void {
        $correo = $_POST['correo'] ?? '';
        $password = $_POST['password'] ?? '';
        $user = $this->usuario->findByEmail($correo);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header('Location: index.php?controller=productos&action=index'); exit;
        }
        $_SESSION['error'] = 'Correo o contraseña incorrectos';
        header('Location: index.php?controller=auth&action=login');
    }
    public function logout(): void { session_destroy(); header('Location: index.php'); }
}
