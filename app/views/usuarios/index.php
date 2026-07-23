<?php require __DIR__.'/../layouts/header.php'; ?>
<div class="page-head">
    <div>
        <span class="tag">Administración</span>
        <h2>Gestión de usuarios</h2>
    </div>
    <a class="btn" href="index.php?controller=usuarios&action=create">+ Nuevo usuario</a>
</div>
<section class="panel">
<table>
<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Cargo</th><th>Acciones</th></tr>
<?php foreach($usuarios as $u): ?>
<tr>
<td><?= $u['id_usuario'] ?></td>
<td><?= htmlspecialchars($u['nombre'].' '.$u['apellido']) ?></td>
<td><?= htmlspecialchars($u['correo']) ?></td>
<td><?= htmlspecialchars($u['telefono']) ?></td>
<td><?= $u['cargo'] ?></td>
<td><a href="index.php?controller=usuarios&action=edit&id=<?= $u['id_usuario'] ?>">Editar</a> · <a class="action-delete" onclick="return confirm('¿Eliminar?')" href="index.php?controller=usuarios&action=delete&id=<?= $u['id_usuario'] ?>">Eliminar</a></td>
</tr>
<?php endforeach; ?>
</table>
</section>
<?php require __DIR__.'/../layouts/footer.php'; ?>
