<?php
class Producto {
    private PDO $db;
    public function __construct(){ $this->db = (new Database())->connect(); }
    public function all(): array { return $this->db->query('SELECT * FROM productos ORDER BY id_producto DESC')->fetchAll(); }
    public function find($id){ $st=$this->db->prepare('SELECT * FROM productos WHERE id_producto=?'); $st->execute([$id]); return $st->fetch(); }
    public function create($d): void { $this->db->prepare('INSERT INTO productos(nombre,precio,stock) VALUES(?,?,?)')->execute([$d['nombre'],$d['precio'],$d['stock']]); }
    public function update($id,$d): void { $this->db->prepare('UPDATE productos SET nombre=?,precio=?,stock=? WHERE id_producto=?')->execute([$d['nombre'],$d['precio'],$d['stock'],$id]); }
    public function delete($id): void { $this->db->prepare('DELETE FROM productos WHERE id_producto=?')->execute([$id]); }
}
