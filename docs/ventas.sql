-- Base de datos compatible con el proyecto Sistema de Ventas UniNorte
-- Importar en phpMyAdmin o ejecutar con: mysql -u root < ventas.sql

DROP DATABASE IF EXISTS ventas;
CREATE DATABASE ventas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ventas;

-- Productos
CREATE TABLE tm_producto (
  prod_id INT(11) NOT NULL AUTO_INCREMENT,
  prod_nom VARCHAR(150) NOT NULL,
  fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fech_modi DATETIME DEFAULT NULL,
  fech_elim DATETIME DEFAULT NULL,
  est TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (prod_id),
  INDEX idx_producto_estado (est)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuarios: estructura indicada en el PDF + compatibilidad con el CRUD existente
CREATE TABLE tm_usuario (
  -- Nombres definidos por las indicaciones del trabajo
  usu_id INT(11) DEFAULT NULL,
  usu_nom VARCHAR(150) DEFAULT NULL,
  usu_sesion VARCHAR(150) DEFAULT NULL,
  usu_clave VARCHAR(255) DEFAULT NULL,

  -- Nombres usados por el modelo/controlador actual
  user_id INT(11) NOT NULL AUTO_INCREMENT,
  user_nom VARCHAR(150) DEFAULT NULL,
  user_ape VARCHAR(150) DEFAULT NULL,
  user_usuario VARCHAR(150) DEFAULT NULL,
  user_contra VARCHAR(255) DEFAULT NULL,

  fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fech_modi DATETIME DEFAULT NULL,
  fech_elim DATETIME DEFAULT NULL,
  est TINYINT(1) NOT NULL DEFAULT 1,

  PRIMARY KEY (user_id),
  UNIQUE KEY uq_usu_sesion (usu_sesion),
  UNIQUE KEY uq_user_usuario (user_usuario),
  INDEX idx_usuario_estado (est)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sin triggers: el modelo PHP mantiene las operaciones de usuarios.

-- Datos de ejemplo del CRUD de productos
INSERT INTO tm_producto (prod_nom, est) VALUES
('Gaseosa Pulp Pomelo 1L', 1),
('Agua San Mateo 1.5L', 1),
('Arroz Costeño 750g', 1);
