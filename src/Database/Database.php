<?php

namespace Database;

use PDO;

class Database
{
    private static ?PDO $conexion = null;

    public static function getConexion(): PDO
    {
        if (self::$conexion === null) {
            self::$conexion = new PDO(
                'mysql:host=localhost:3306;dbname=test',
                'root',
                '3012'
            );
        }

        return self::$conexion;
    }
}
