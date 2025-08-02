<?php
require_once __DIR__ . '/../config/db.php';

class Usuario {
    public static function obtenerTodos($conn) {
        $stmt = $conn->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function insertar($conn, $nombre, $email) {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email) VALUES (?, ?)");
        return $stmt->execute([$nombre, $email]);
    }

    public static function actualizar($conn, $id, $nombre, $email) {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?");
        return $stmt->execute([$nombre, $email, $id]);
    }

    public static function eliminar($conn, $id) {
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
