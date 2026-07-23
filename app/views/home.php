<?php require __DIR__.'/layouts/header.php'; ?>
<section class="hero">
    <div class="hero-text">
        <span class="tag">Software empresarial</span>
        <h2>Administra productos, ventas y facturas en un solo lugar</h2>
        <p>Plataforma web desarrollada en PHP con modelo MVC y base de datos MySQL para controlar usuarios, inventario y facturación de manera rápida y segura.</p>
        <div class="hero-actions">
            <a class="btn" href="index.php?controller=auth&action=login">Ingresar al sistema</a>
            <a class="btn btn-outline" href="#servicios">Ver servicios</a>
        </div>
    </div>
    <div class="hero-card">
        <h3>Panel de gestión</h3>
        <ul>
            <li>✓ Control de productos</li>
            <li>✓ Registro de ventas</li>
            <li>✓ Factura para imprimir</li>
            <li>✓ Roles de administrador y empleado</li>
        </ul>
    </div>
</section>

<section class="cards" id="servicios">
    <div class="card">
        <div class="icon">🎯</div>
        <h3>Misión</h3>
        <p>Brindar soluciones comerciales eficientes que faciliten el control de ventas, productos y facturación.</p>
    </div>
    <div class="card">
        <div class="icon">🚀</div>
        <h3>Visión</h3>
        <p>Ser una empresa reconocida por innovación, cumplimiento y excelente servicio al cliente.</p>
    </div>
    <div class="card">
        <div class="icon">🧾</div>
        <h3>Servicios</h3>
        <p>Venta de productos, control de inventario, facturación, reportes y atención comercial.</p>
    </div>
</section>
<?php require __DIR__.'/layouts/footer.php'; ?>
