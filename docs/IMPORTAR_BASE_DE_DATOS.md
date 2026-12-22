# Importar la base de datos en XAMPP

El archivo de importación es `docs/ventas.sql`.

## 1. Activar los servicios

1. Abrir **XAMPP Control Panel**.
2. Iniciar **Apache**.
3. Iniciar **MySQL**.

Si MariaDB no inicia, revisar `C:\xampp\mysql\data\mysql_error.log`.

## 2. Importar desde phpMyAdmin

1. Abrir `http://localhost/phpmyadmin`.
2. Entrar en **Importar**.
3. Seleccionar `docs/ventas.sql`.
4. Pulsar **Importar**.

El SQL crea automáticamente:

- Base de datos `ventas`.
- Tabla `tm_producto`.
- Tabla `tm_usuario`.
- Relaciones de compatibilidad entre los nombres del PDF y el CRUD actual.
- Tres productos de ejemplo.

## 3. Verificar

Abrir:

`http://localhost/SISTEMA_VENTASUNINORTE_TM/docs/verificar_bd.php`

## 4. Usuario de acceso

No se incluye ningún usuario precargado. Debe registrarse desde el módulo **Usuarios**, como exige el trabajo.
