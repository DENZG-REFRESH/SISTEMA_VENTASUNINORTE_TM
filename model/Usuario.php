<?php

// La clase Usuario hereda las funciones de la clase Conectar
class Usuario extends Conectar
{
    // ==========================================
    // 1. OBTENER TODOS LOS USUARIOS (SELECT)
    // ==========================================
    public function get_usuarios()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT
                    user_id,
                    usu_nom AS user_nom,
                    '' AS user_ape,
                    usu_sesion AS user_usuario,
                    fech_crea,
                    fech_modi,
                    fech_elim,
                    est
                FROM tm_usuario
                WHERE est = 1";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // ==========================================
    // 2. OBTENER USUARIO POR ID (SELECT)
    // ==========================================
    public function get_usuarios_x_id($user_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT
                    user_id,
                    usu_nom AS user_nom,
                    '' AS user_ape,
                    usu_sesion AS user_usuario,
                    usu_clave AS user_contra
                FROM tm_usuario
                WHERE user_id = ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $user_id);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // ==========================================
    // 3. ELIMINAR USUARIO (DELETE LÓGICO)
    // ==========================================
    public function delete_usuario($user_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_usuario
                SET
                    est = 0,
                    fech_elim = NOW()
                WHERE user_id = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $user_id);
        $sql->execute();

        return $sql->rowCount();
    }


    // ==========================================
    // 4. INSERTAR NUEVO USUARIO (INSERT)
    // ==========================================
    public function insert_usuario(
        $user_nom,
        $user_ape,
        $user_usuario,
        $user_contra
    ) {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_usuario
                (
                    usu_nom,
                    usu_sesion,
                    usu_clave,
                    fech_crea,
                    fech_modi,
                    fech_elim,
                    est
                )
                VALUES (?, ?, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $user_nom);
        $sql->bindValue(2, $user_usuario);
        $sql->bindValue(3, password_hash($user_contra, PASSWORD_DEFAULT));

        $resultado = $sql->execute();

        if ($resultado) {
            $nuevo_id = $conectar->lastInsertId();
            $sync = $conectar->prepare("UPDATE tm_usuario SET usu_id = ? WHERE user_id = ?");
            $sync->bindValue(1, $nuevo_id);
            $sync->bindValue(2, $nuevo_id);
            $sync->execute();
        }

        return $resultado;
    }


    // ==========================================
    // 5. ACTUALIZAR USUARIO (UPDATE)
    // ==========================================
    public function update_usuario(
        $user_id,
        $user_nom,
        $user_ape,
        $user_usuario,
        $user_contra
    ) {
        $conectar = parent::conexion();
        parent::set_names();

        // Si se escribe una contraseña nueva, también se actualiza.
        if (!empty($user_contra)) {

            $sql = "UPDATE tm_usuario
                    SET
                        usu_nom = ?,
                        usu_sesion = ?,
                        usu_clave = ?,
                        fech_modi = NOW()
                    WHERE user_id = ?";

            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $user_nom);
            $sql->bindValue(2, $user_usuario);
            $sql->bindValue(3, password_hash($user_contra, PASSWORD_DEFAULT));
            $sql->bindValue(4, $user_id);

        } else {

            $sql = "UPDATE tm_usuario
                    SET
                        usu_nom = ?,
                        usu_sesion = ?,
                        fech_modi = NOW()
                    WHERE user_id = ?";

            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $user_nom);
            $sql->bindValue(2, $user_usuario);
            $sql->bindValue(3, $user_id);
        }

        return $sql->execute();
    }

    // ==========================================
    // 6. VALIDAR USUARIO (SELECT)
    // ==========================================
    public function validar_usuario($usuario, $clave)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT user_id AS usu_id, usu_nom, usu_sesion, usu_clave
                FROM tm_usuario
                WHERE usu_sesion = ? AND est = 1
                LIMIT 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usuario);
        $sql->execute();

        $row = $sql->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($clave, $row['usu_clave'])) {
            return $row;
        }

        return false;
    }

    // ==========================================
    // 7. VERIFICAR SI EXISTE SESIÓN (SELECT)
    // ==========================================
    public function existe_sesion($usuario)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT user_id FROM tm_usuario WHERE usu_sesion = ? LIMIT 1";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usuario);
        $sql->execute();

        return (bool) $sql->fetchColumn();
    }
}
