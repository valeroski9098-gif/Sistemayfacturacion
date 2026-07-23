<?php require __DIR__.'/../layouts/header.php'; ?>
<section class="invoice">
    <h2>Factura N.° <?= $factura['id_factura'] ?></h2>
    <div class="invoice-meta">
        <p><b>Cliente:</b><br><?= htmlspecialchars($factura['cliente']) ?></p>
        <p><b>Vendedor:</b><br><?= htmlspecialchars($factura['nombre_vendedor']) ?></p>
        <p><b>Fecha y hora:</b><br><?= $factura['fecha'] ?> · <?= $factura['hora'] ?></p>
    </div>
    <table>
        <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>
        <?php foreach($detalles as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['nombre_producto']) ?></td>
            <td>$<?= number_format($d['precio'],2) ?></td>
            <td><?= $d['cantidad'] ?></td>
            <td>$<?= number_format($d['subtotal'],2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total-row"><th colspan="3">TOTAL</th><th>$<?= number_format($factura['total'],2) ?></th></tr>
    </table>
    <br>
    <button onclick="window.print()">Imprimir factura</button>
</section>
<?php require __DIR__.'/../layouts/footer.php'; ?>
