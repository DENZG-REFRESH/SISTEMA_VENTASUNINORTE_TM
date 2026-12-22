<?php
session_start();

require_once('../config/conexion.php');
require_once('../model/Usuario.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../view/login/index.php');
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$clave = $_POST['clave'] ?? '';

if ($usuario === '' || $clave === '') {
    header('Location: ../view/login/index.php?error=1');
    exit;
}

$modelo = new Usuario();
$datos = $modelo->validar_usuario($usuario, $clave);

if (!$datos) {
    header('Location: ../view/login/index.php?error=1');
    exit;
}

$_SESSION['usuario_id'] = $datos['usu_id'];
$_SESSION['usuario_nombre'] = $datos['usu_nom'];
$_SESSION['usuario_sesion'] = $datos['usu_sesion'];

header('Location: ../index.php');
exit;
