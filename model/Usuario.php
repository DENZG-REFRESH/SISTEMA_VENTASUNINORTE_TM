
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
                    user_nom,
                    user_ape,
                    user_usuario,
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

        $sql = "SELECT *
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
                    user_nom,
                    user_ape,
                    user_usuario,
                    user_contra,
                    fech_crea,
                    fech_modi,
                    fech_elim,
                    est
                )
                VALUES (?, ?, ?, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $user_nom);
        $sql->bindValue(2, $user_ape);
        $sql->bindValue(3, $user_usuario);

        // Proteger la contraseña mediante un hash
        $sql->bindValue(4, $user_contra);

        return $sql->execute();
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
                        user_nom = ?,
                        user_ape = ?,
                        user_usuario = ?,
                        user_contra = ?,
                        fech_modi = NOW()
                    WHERE user_id = ?";

            $sql = $conectar->prepare($sql);

            $sql->bindValue(1, $user_nom);
            $sql->bindValue(2, $user_ape);
            $sql->bindValue(3, $user_usuario);

            $sql->bindValue(
                4,
                password_hash($user_contra, PASSWORD_DEFAULT)
            );

            $sql->bindValue(5, $user_id);

        } else {

            // Si la contraseña está vacía, se conserva la anterior.
            $sql = "UPDATE tm_usuario
                    SET
                        user_nom = ?,
                        user_ape = ?,
                        user_usuario = ?,
                        fech_modi = NOW()
                    WHERE user_id = ?";

            $sql = $conectar->prepare($sql);

            $sql->bindValue(1, $user_nom);
            $sql->bindValue(2, $user_ape);
            $sql->bindValue(3, $user_usuario);
            $sql->bindValue(4, $user_id);
        }

        return $sql->execute();
    }

}
