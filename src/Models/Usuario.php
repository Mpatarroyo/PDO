<?php

namespace Models;

use Database\Database;
use PDO;

class Usuario
{
    public function crear(string $nombre, string $telefono): bool
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('INSERT INTO usuarios (nombre, telefono) VALUES (?, ?)');

        return $stmt->execute([$nombre, $telefono]);
    }

    public function obtenerTodos(): array
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('SELECT id, nombre, telefono FROM usuarios');
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): ?array
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('SELECT id, nombre, telefono FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $usuario !== false ? $usuario : null;
    }

    public function actualizar(int $id, string $nombre, string $telefono): bool
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('UPDATE usuarios SET nombre = ?, telefono = ? WHERE id = ?');

        return $stmt->execute([$nombre, $telefono, $id]);
    }

    public function eliminar(int $id): bool
    {
        $dbh = Database::getConexion();
        $stmt = $dbh->prepare('DELETE FROM usuarios WHERE id = ?');

        return $stmt->execute([$id]);
    }
}
