<?php
class Usuario {
    private PDO $db;
    public function __construct(){ $this->db = (new Database())->connect(); }
    public function all(): array { return $this->db->query('SELECT * FROM usuarios ORDER BY id_usuario DESC')->fetchAll(); }
    public function find($id){ $st=$this->db->prepare('SELECT * FROM usuarios WHERE id_usuario=?'); $st->execute([$id]); return $st->fetch(); }
    public function findByEmail($correo){ $st=$this->db->prepare('SELECT * FROM usuarios WHERE correo=?'); $st->execute([$correo]); return $st->fetch(); }
    public function create($d): void { $st=$this->db->prepare('INSERT INTO usuarios(nombre,apellido,correo,telefono,cargo,password) VALUES(?,?,?,?,?,?)'); $st->execute([$d['nombre'],$d['apellido'],$d['correo'],$d['telefono'],$d['cargo'],password_hash($d['password'], PASSWORD_DEFAULT)]); }
    public function update($id,$d): void {
        if (!empty($d['password'])) { $sql='UPDATE usuarios SET nombre=?,apellido=?,correo=?,telefono=?,cargo=?,password=? WHERE id_usuario=?'; $params=[$d['nombre'],$d['apellido'],$d['correo'],$d['telefono'],$d['cargo'],password_hash($d['password'], PASSWORD_DEFAULT),$id]; }
        else { $sql='UPDATE usuarios SET nombre=?,apellido=?,correo=?,telefono=?,cargo=? WHERE id_usuario=?'; $params=[$d['nombre'],$d['apellido'],$d['correo'],$d['telefono'],$d['cargo'],$id]; }
        $this->db->prepare($sql)->execute($params);
    }
    public function delete($id): void { $this->db->prepare('DELETE FROM usuarios WHERE id_usuario=?')->execute([$id]); }
}
