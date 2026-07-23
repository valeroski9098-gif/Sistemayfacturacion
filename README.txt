SISTEMA DE FACTURACIÓN MVC - PHP + MySQL

INSTALACIÓN EN XAMPP
1. Copie la carpeta sistema_facturacion_mvc dentro de C:\xampp\htdocs\
2. Abra phpMyAdmin y cree/importe la base de datos usando:
   database/sistema_facturacion.sql
3. Verifique la conexión en:
   app/config/database.php
4. Ingrese desde:
   http://localhost/sistema_facturacion_mvc/

USUARIOS DE PRUEBA
Administrador:
Correo: admin@empresa.com
Contraseña: admin123

Empleado:
Correo: empleado@empresa.com
Contraseña: empleado123

PERMISOS
- Administrador: CRUD completo en usuarios, productos y facturación.
- Empleado: CRUD en productos y facturación. No gestiona usuarios.
