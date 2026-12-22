
<?php

require_once("../config/conexion.php");
require_once("../model/Usuario.php");

$usuario = new Usuario();

header("Content-Type: application/json; charset=utf-8");

$op = isset($_GET["op"]) ? $_GET["op"] : "";

switch ($op) {

    // =====================================
    // LISTAR USUARIOS
    // =====================================
    case "listar":

        $datos = $usuario->get_usuarios();
        $data = array();

        foreach ($datos as $row) {

            $sub_array = array();

            $sub_array[] = htmlspecialchars($row["user_nom"]);
            $sub_array[] = htmlspecialchars($row["user_ape"]);
            $sub_array[] = htmlspecialchars($row["user_usuario"]);

            $sub_array[] = '
                <button type="button"
                    onClick="editar(' . $row["user_id"] . ');"
                    class="btn btn-outline-primary btn-icon">
                    <div class="fa fa-edit"></div>
                </button>';

            $sub_array[] = '
                <button type="button"
                    onClick="eliminar(' . $row["user_id"] . ');"
                    class="btn btn-outline-danger btn-icon">
                    <div class="fa fa-trash"></div>
                </button>';

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );

        echo json_encode($results, JSON_UNESCAPED_UNICODE);

        break;


    // =====================================
    // GUARDAR O EDITAR USUARIO
    // =====================================
    case "guardaryeditar":

        $user_id = isset($_POST["user_id"]) ? $_POST["user_id"] : "";

        $user_nom = trim($_POST["user_nom"] ?? "");
        $user_ape = trim($_POST["user_ape"] ?? "");
        $user_usuario = trim($_POST["user_usuario"] ?? "");
        $user_contra = $_POST["user_contra"] ?? "";

        if (
            $user_nom === "" ||
            $user_ape === "" ||
            $user_usuario === ""
        ) {

            echo json_encode(array(
                "status" => "error",
                "message" => "Complete todos los campos obligatorios."
            ));

            break;
        }

        if ($user_id === "") {

            // Registrar nuevo usuario
            if (trim($user_contra) === "") {

                echo json_encode(array(
                    "status" => "error",
                    "message" => "La contraseña es obligatoria para registrar."
                ));

                break;
            }

            $resultado = $usuario->insert_usuario(
                $user_nom,
                $user_ape,
                $user_usuario,
                $user_contra
            );

        } else {

            // Actualizar usuario existente
            $resultado = $usuario->update_usuario(
                $user_id,
                $user_nom,
                $user_ape,
                $user_usuario,
                $user_contra
            );

        }

        if ($resultado) {

            echo json_encode(array(
                "status" => "success",
                "message" => "El usuario se guardó correctamente."
            ));

        } else {

            echo json_encode(array(
                "status" => "error",
                "message" => "No se pudo guardar el usuario."
            ));

        }

        break;


    // =====================================
    // MOSTRAR UN USUARIO
    // =====================================
    case "mostrar":

        $user_id = $_POST["user_id"] ?? "";

        $datos = $usuario->get_usuarios_x_id($user_id);

        if (is_array($datos) && count($datos) > 0) {

            $row = $datos[0];

            $output = array(
                "user_id" => $row["user_id"],
                "user_nom" => $row["user_nom"],
                "user_ape" => $row["user_ape"],
                "user_usuario" => $row["user_usuario"]
            );

            echo json_encode($output, JSON_UNESCAPED_UNICODE);

        } else {

            echo json_encode(array(
                "status" => "error",
                "message" => "No se encontró el usuario."
            ));

        }

        break;


    // =====================================
    // ELIMINAR USUARIO
    // =====================================
    case "eliminar":

        $user_id = $_POST["user_id"] ?? "";

        if ($user_id === "") {

            echo json_encode(array(
                "status" => "error",
                "message" => "No se recibió el ID del usuario."
            ));

            break;
        }

        $resultado = $usuario->delete_usuario($user_id);

        if ($resultado) {

            echo json_encode(array(
                "status" => "success",
                "message" => "El usuario fue eliminado correctamente."
            ));

        } else {

            echo json_encode(array(
                "status" => "error",
                "message" => "No se pudo eliminar el usuario."
            ));

        }

        break;


    default:

        echo json_encode(array(
            "status" => "error",
            "message" => "Operación no válida."
        ));

        break;
}
