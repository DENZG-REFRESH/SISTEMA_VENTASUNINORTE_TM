<?php

require_once("../config/conexion.php");
require_once("../model/Producto.php");

$producto = new Producto();

switch ($_GET["op"]) {

    case "listar":
        $datos = $producto->get_product();

        $data = array();

        foreach ($datos as $row) {
            $sub_array = array();

            $sub_array[] = $row["prod_nom"];
            $sub_array[] = '<button type="button" onClick="editar(' . $row["prod_id"] . ');" id="' . $row["prod_id"] . '" class="btn btn-outline-primary btn-icon"><div class="fa fa-edit"></div></button>';
            $sub_array[] = '<button type="button" onClick="eliminar(' . $row["prod_id"] . ');" id="' . $row["prod_id"] . '" class="btn btn-outline-danger btn-icon"><div class="fa fa-trash"></div></button>';

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );

        echo json_encode($results);

        break;

    case "guardaryeditar":
        $prod_id = $_POST["prod_id"] ?? "";
        $prod_nom = trim($_POST["prod_nom"] ?? "");

        if ($prod_nom === "") {
            echo json_encode(["status" => "error", "message" => "Ingrese el nombre del producto"]);
            break;
        }

        if ($prod_id === "") {
            $producto->insert_product($prod_nom);
            echo json_encode(["status" => "success", "message" => "Producto registrado correctamente"]);
        } else {
            $producto->update_product($prod_id, $prod_nom);
            echo json_encode(["status" => "success", "message" => "Producto actualizado correctamente"]);
        }
        break;

    case "mostrar":
        $prod_id = $_POST["prod_id"] ?? "";
        $datos = $prod_id !== "" ? $producto->get_producto_x_id($prod_id) : [];

        if (is_array($datos) && count($datos) > 0) {
            $row = $datos[0];
            echo json_encode([
                "prod_id" => $row["prod_id"],
                "prod_nom" => $row["prod_nom"]
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(["status" => "error", "message" => "Producto no encontrado"]);
        }
        break;

    case "eliminar":
        $producto->delete_product($_POST["prod_id"]);
        break;
}