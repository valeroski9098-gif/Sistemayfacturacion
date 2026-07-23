<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Facturación</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <div class="logo">SF</div>
        <div>
            <h1>Sistema de Facturación</h1>
            <span>Gestión comercial y ventas</span>
        </div>
    </div>
    <nav class="menu">
        <a href="index.php">Inicio</a>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="index.php?controller=productos&action=index">Productos</a>
            <a href="index.php?controller=facturas&action=index">Facturación</a>
            <?php if($_SESSION['user']['cargo']==='ADMINISTRADOR'): ?>
                <a href="index.php?controller=usuarios&action=index">Usuarios</a>
            <?php endif; ?>
            <span class="user-pill"><?= htmlspecialchars($_SESSION['user']['nombre'] ?? 'Usuario') ?> · <?= htmlspecialchars($_SESSION['user']['cargo'] ?? '') ?></span>
            <a class="btn btn-light" href="index.php?controller=auth&action=logout">Salir</a>
        <?php else: ?>
            <a class="btn btn-light" href="index.php?controller=auth&action=login">Ingresar</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
