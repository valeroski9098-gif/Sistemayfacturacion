CREATE DATABASE IF NOT EXISTS sistema_facturacion CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sistema_facturacion;

DROP TABLE IF EXISTS factura_detalle;
DROP TABLE IF EXISTS facturas;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  apellido VARCHAR(80) NOT NULL,
  correo VARCHAR(120) NOT NULL UNIQUE,
  telefono VARCHAR(30) NOT NULL,
  cargo ENUM('ADMINISTRADOR','EMPLEADO') NOT NULL,
  password VARCHAR(255) NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  precio DECIMAL(12,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE facturas (
  id_factura INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL,
  nombre_vendedor VARCHAR(160) NOT NULL,
  cliente VARCHAR(160) NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE factura_detalle (
  id_detalle INT AUTO_INCREMENT PRIMARY KEY,
  id_factura INT NOT NULL,
  id_producto INT NOT NULL,
  nombre_producto VARCHAR(120) NOT NULL,
  precio DECIMAL(12,2) NOT NULL,
  cantidad INT NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_factura) REFERENCES facturas(id_factura) ON DELETE CASCADE,
  FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

INSERT INTO usuarios (nombre, apellido, correo, telefono, cargo, password) VALUES
('Administrador', 'Sistema', 'admin@empresa.com', '3000000000', 'ADMINISTRADOR', '$2y$12$da1w4rV7VLVVwo6zYYoo8ejsQPG0Crw7oP.itxCX02DZaUOs35S5e'),
('Empleado', 'Ventas', 'empleado@empresa.com', '3111111111', 'EMPLEADO', '$2y$12$B2OhUhxso/YD6LcAPiuzeuSokJizM4vAI.Zam6hKQxLPGyqJ82Gqi');

INSERT INTO productos (nombre, precio, stock) VALUES
('Computador Portátil', 2500000, 8),
('Mouse Inalámbrico', 45000, 25),
('Teclado USB', 70000, 18);
