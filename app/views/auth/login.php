<?php require __DIR__.'/../layouts/header.php'; ?>
<section class="login-page">
    <div class="login-info">
        <span class="tag">Acceso seguro</span>
        <h2>Bienvenido nuevamente</h2>
        <p>Ingresa con tu correo y contraseña para administrar productos, ventas y facturación según tu rol.</p>
        <div class="credentials">
            <p><b>Administrador:</b> admin@empresa.com / admin123</p>
            <p><b>Empleado:</b> empleado@empresa.com / empleado123</p>
        </div>
    </div>
    <form class="form login-card" method="POST" action="index.php?controller=auth&action=authenticate">
        <h2>Ingreso al sistema</h2>
        <?php if(isset($_SESSION['error'])){ echo '<p class="error">'.$_SESSION['error'].'</p>'; unset($_SESSION['error']); } ?>
        <label>Correo electrónico</label>
        <input type="email" name="correo" placeholder="usuario@empresa.com" required>
        <label>Contraseña</label>
        <input type="password" name="password" placeholder="Ingrese su contraseña" required>
        <button>Ingresar</button>
    </form>
</section>
<?php require __DIR__.'/../layouts/footer.php'; ?>
