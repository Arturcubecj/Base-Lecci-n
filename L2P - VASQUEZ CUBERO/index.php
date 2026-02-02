<?php
require_once 'controlador/UsuarioControlador.php';
$accion= $_GET['accion'] ?? 'inicio';
$usuarioCtrl = new UsuarioControlador();
switch ($accion) {
    case 'login':
        include 'vista/login.php';
        break;

    case 'procesarLogin':
        $usuarioCtrl->procesarLogin($_POST['usuario'], $_POST['clave']);
        break;

    default:
        include 'vista/menu.php';
        break;
}
?>