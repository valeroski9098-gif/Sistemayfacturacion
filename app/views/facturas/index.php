<?php require __DIR__.'/../layouts/header.php'; ?>
<div class="page-head">
    <div>
        <span class="tag">Ventas</span>
        <h2>Ventas y facturación</h2>
    </div>
    <a class="btn" href="index.php?controller=facturas&action=create">+ Nueva factura</a>
</div>
<section class="panel">
<table>
<tr><th>ID</th><th>Vendedor</th><th>Cliente</th><th>Fecha</th><th>Hora</th><th>Total</th><th>Acciones</th></tr>
<?php foreach($facturas as $f): ?>
<tr>
<td><?= $f['id_factura'] ?></td>
<td><?= htmlspecialchars($f['nombre_vendedor']) ?></td>
<td><?= htmlspecialchars($f['cliente']) ?></td>
<td><?= $f['fecha'] ?></td>
<td><?= $f['hora'] ?></td>
<td>$<?= number_format($f['total'],2) ?></td>
<td><a href="index.php?controller=facturas&action=show&id=<?= $f['id_factura'] ?>">Ver factura</a> · <a class="action-delete" onclick="return confirm('¿Eliminar?')" href="index.php?controller=facturas&action=delete&id=<?= $f['id_factura'] ?>">Eliminar</a></td>
</tr>
<?php endforeach; ?>
</table>
</section>
<?php require __DIR__.'/../layouts/footer.php'; ?>
