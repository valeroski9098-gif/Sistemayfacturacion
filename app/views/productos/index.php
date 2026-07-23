<?php require __DIR__.'/../layouts/header.php'; ?>
<div class="page-head">
    <div>
        <span class="tag">Inventario</span>
        <h2>Gestión de productos</h2>
    </div>
    <a class="btn" href="index.php?controller=productos&action=create">+ Nuevo producto</a>
</div>
<section class="panel">
<table>
<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
<?php foreach($productos as $p): ?>
<tr>
<td><?= $p['id_producto'] ?></td>
<td><?= htmlspecialchars($p['nombre']) ?></td>
<td>$<?= number_format($p['precio'],2) ?></td>
<td><?= $p['stock'] ?></td>
<td><a href="index.php?controller=productos&action=edit&id=<?= $p['id_producto'] ?>">Editar</a> · <a class="action-delete" onclick="return confirm('¿Eliminar?')" href="index.php?controller=productos&action=delete&id=<?= $p['id_producto'] ?>">Eliminar</a></td>
</tr>
<?php endforeach; ?>
</table>
</section>
<?php require __DIR__.'/../layouts/footer.php'; ?>
