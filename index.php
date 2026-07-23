<?php
session_start();
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/models/Usuario.php';
require_once __DIR__ . '/app/models/Producto.php';
require_once __DIR__ . '/app/models/Factura.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/HomeController.php';
require_once __DIR__ . '/app/controllers/UsuarioController.php';
require_once __DIR__ . '/app/controllers/ProductoController.php';
require_once __DIR__ . '/app/controllers/FacturaController.php';

$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

$map = [
 'home' => HomeController::class,
 'auth' => AuthController::class,
 'usuarios' => UsuarioController::class,
 'productos' => ProductoController::class,
 'facturas' => FacturaController::class,
];

if (!isset($map[$controller])) { http_response_code(404); exit('Controlador no encontrado'); }
$obj = new $map[$controller]();
if (!method_exists($obj, $action)) { http_response_code(404); exit('Acción no encontrada'); }
$obj->$action();
