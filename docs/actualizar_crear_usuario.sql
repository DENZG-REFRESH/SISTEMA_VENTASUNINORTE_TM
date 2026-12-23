-- Actualización para el registro de usuarios desde Login
-- Compatible con tm_usuario de docs/ventas-descargada.sql

USE ventas;

ALTER TABLE tm_usuario
  MODIFY usu_clave VARCHAR(255) NOT NULL;

-- Agrega el índice solo si todavía no existe
SET @existe = (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = 'ventas'
    AND TABLE_NAME = 'tm_usuario'
    AND INDEX_NAME = 'uq_usu_sesion'
);

SET @sql = IF(
  @existe = 0,
  'ALTER TABLE tm_usuario ADD UNIQUE INDEX uq_usu_sesion (usu_sesion)',
  'SELECT 1'
);

PREPARE sentencia FROM @sql;
EXECUTE sentencia;
DEALLOCATE PREPARE sentencia;
