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

DELIMITER $$

CREATE TRIGGER trg_usuario_insert_sync
BEFORE INSERT ON tm_usuario
FOR EACH ROW
BEGIN
  IF (NEW.usu_nom IS NULL OR NEW.usu_nom = '') AND NEW.user_nom IS NOT NULL THEN
    SET NEW.usu_nom = NEW.user_nom;
  ELSEIF NEW.usu_nom IS NOT NULL THEN
    SET NEW.user_nom = NEW.usu_nom;
  END IF;

  IF (NEW.usu_sesion IS NULL OR NEW.usu_sesion = '') AND NEW.user_usuario IS NOT NULL THEN
    SET NEW.usu_sesion = NEW.user_usuario;
  ELSEIF NEW.usu_sesion IS NOT NULL THEN
    SET NEW.user_usuario = NEW.usu_sesion;
  END IF;

  IF (NEW.usu_clave IS NULL OR NEW.usu_clave = '') AND NEW.user_contra IS NOT NULL THEN
    SET NEW.usu_clave = NEW.user_contra;
  ELSEIF NEW.usu_clave IS NOT NULL THEN
    SET NEW.user_contra = NEW.usu_clave;
  END IF;

  IF NEW.est IS NULL THEN
    SET NEW.est = 1;
  END IF;
END$$

CREATE TRIGGER trg_usuario_insert_id_sync
AFTER INSERT ON tm_usuario
FOR EACH ROW
BEGIN
  UPDATE tm_usuario SET usu_id = NEW.user_id WHERE user_id = NEW.user_id;
END$$

CREATE TRIGGER trg_usuario_update_sync
BEFORE UPDATE ON tm_usuario
FOR EACH ROW
BEGIN
  IF NOT (NEW.user_nom <=> OLD.user_nom) THEN
    SET NEW.usu_nom = NEW.user_nom;
  ELSEIF NOT (NEW.usu_nom <=> OLD.usu_nom) THEN
    SET NEW.user_nom = NEW.usu_nom;
  END IF;

  IF NOT (NEW.user_usuario <=> OLD.user_usuario) THEN
    SET NEW.usu_sesion = NEW.user_usuario;
  ELSEIF NOT (NEW.usu_sesion <=> OLD.usu_sesion) THEN
    SET NEW.user_usuario = NEW.usu_sesion;
  END IF;

  IF NOT (NEW.user_contra <=> OLD.user_contra) THEN
    SET NEW.usu_clave = NEW.user_contra;
  ELSEIF NOT (NEW.usu_clave <=> OLD.usu_clave) THEN
    SET NEW.user_contra = NEW.usu_clave;
  END IF;

  SET NEW.usu_id = NEW.user_id;
END$$

DELIMITER ;

-- Datos de ejemplo del CRUD de productos
INSERT INTO tm_producto (prod_nom, est) VALUES
('Gaseosa Pulp Pomelo 1L', 1),
('Agua San Mateo 1.5L', 1),
('Arroz Costeño 750g', 1);
