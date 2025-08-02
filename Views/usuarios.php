<?php
require_once '../models/Usuario.php';
require_once '../config/db.php';

$usuarios = Usuario::obtenerTodos($conn);

// Revisar si estamos editando
$editando = false;
$usuarioEditado = [
    'id' => '',
    'nombre' => '',
    'email' => ''
];

if (isset($_GET['editar'])) {
    $editando = true;
    $idEditar = $_GET['editar'];
    foreach ($usuarios as $u) {
        if ($u['id'] == $idEditar) {
            $usuarioEditado = $u;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        h1 {
            color: #333;
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background-color: #fff;
            padding: 25px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 30px;
        }

        input[type="text"],
        input[type="email"] {
            padding: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            padding: 10px 20px;
            background-color: #2b7cff;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #155dff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #2b7cff;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn-delete {
            background-color: #e74c3c;
            padding: 6px 12px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }

        .btn-edit {
            background-color: #f39c12;
            padding: 6px 12px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background-color: #d68910;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Gestión de Usuarios</h1>

    <form method="POST" action="../controllers/UsuarioController.php?accion=<?= $editando ? 'actualizar' : 'insertar' ?>">
        <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars($usuarioEditado['id']) ?>">
        <?php endif; ?>
        <input type="text" name="nombre" placeholder="Nombre" required value="<?= htmlspecialchars($usuarioEditado['nombre']) ?>">
        <input type="email" name="email" placeholder="Correo electrónico" required value="<?= htmlspecialchars($usuarioEditado['email']) ?>">
        <button type="submit"><?= $editando ? 'Actualizar Usuario' : 'Agregar Usuario' ?></button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['id']) ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <a class="btn-edit" href="?editar=<?= $u['id'] ?>">Editar</a>
                        <a class="btn-delete" href="../controllers/UsuarioController.php?accion=eliminar&id=<?= $u['id'] ?>" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
