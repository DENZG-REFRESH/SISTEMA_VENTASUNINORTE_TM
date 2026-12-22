<?php
session_start();

require_once('../config/conexion.php');
require_once('../model/Usuario.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../view/login/index.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$clave = $_POST['clave'] ?? '';
$confirmar = $_POST['confirmar'] ?? '';

if ($nombre === '' || $usuario === '' || $clave === '' || $confirmar === '') {
    header('Location: ../view/login/index.php?registro=campos&tab=registro');
    exit;
}

if ($clave !== $confirmar) {
    header('Location: ../view/login/index.php?registro=clave&tab=registro');
    exit;
}

if (strlen($clave) < 6) {
    header('Location: ../view/login/index.php?registro=corta&tab=registro');
    exit;
}

$modelo = new Usuario();

if ($modelo->existe_sesion($usuario)) {
    header('Location: ../view/login/index.php?registro=existente&tab=registro');
    exit;
}

if ($modelo->insert_usuario($nombre, '', $usuario, $clave)) {
    header('Location: ../view/login/index.php?registro=ok');
    exit;
}

header('Location: ../view/login/index.php?registro=error&tab=registro');
exit;
