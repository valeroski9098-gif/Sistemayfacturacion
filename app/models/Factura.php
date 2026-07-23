<?php
class Factura {
    private PDO $db;
    public function __construct(){ $this->db = (new Database())->connect(); }
    public function all(): array { return $this->db->query('SELECT * FROM facturas ORDER BY id_factura DESC')->fetchAll(); }
    public function find($id){ $st=$this->db->prepare('SELECT * FROM facturas WHERE id_factura=?'); $st->execute([$id]); return $st->fetch(); }
    public function details($id): array { $st=$this->db->prepare('SELECT * FROM factura_detalle WHERE id_factura=?'); $st->execute([$id]); return $st->fetchAll(); }
    public function create($cliente, $productos, $cantidades): int {
        $this->db->beginTransaction();
        $user = $_SESSION['user']; $fecha=date('Y-m-d'); $hora=date('H:i:s');
        $nombreVendedor = $user['nombre'].' '.$user['apellido'];
        $this->db->prepare('INSERT INTO facturas(id_usuario,nombre_vendedor,cliente,fecha,hora,total) VALUES(?,?,?,?,?,0)')->execute([$user['id_usuario'],$nombreVendedor,$cliente,$fecha,$hora]);
        $idFactura = (int)$this->db->lastInsertId(); $total=0;
        foreach ($productos as $i=>$idProducto) {
            $cantidad=(int)($cantidades[$i] ?? 0); if ($cantidad<=0) continue;
            $st=$this->db->prepare('SELECT * FROM productos WHERE id_producto=?'); $st->execute([$idProducto]); $p=$st->fetch();
            if (!$p || $p['stock'] < $cantidad) continue;
            $subtotal=$p['precio']*$cantidad; $total += $subtotal;
            $this->db->prepare('INSERT INTO factura_detalle(id_factura,id_producto,nombre_producto,precio,cantidad,subtotal) VALUES(?,?,?,?,?,?)')->execute([$idFactura,$p['id_producto'],$p['nombre'],$p['precio'],$cantidad,$subtotal]);
            $this->db->prepare('UPDATE productos SET stock=stock-? WHERE id_producto=?')->execute([$cantidad,$p['id_producto']]);
        }
        $this->db->prepare('UPDATE facturas SET total=? WHERE id_factura=?')->execute([$total,$idFactura]);
        $this->db->commit(); return $idFactura;
    }
    public function delete($id): void { $this->db->prepare('DELETE FROM facturas WHERE id_factura=?')->execute([$id]); }
}
