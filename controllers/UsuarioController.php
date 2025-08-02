<?php
require_once '../models/Usuario.php';
require_once '../config/db.php';

$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'insertar':
        Usuario::insertar($conn, $_POST['nombre'], $_POST['email']);
        break;

    case 'actualizar':
        Usuario::actualizar($conn, $_POST['id'], $_POST['nombre'], $_POST['email']);
        break;

    case 'eliminar':
        Usuario::eliminar($conn, $_GET['id']);
        break;
}

header("Location: ../views/usuarios.php");
