<?php

class Database
{
    private static $host = "127.0.0.1";

    private static $port = "3309";
    private static $dbname = "tiposangre";
    private static $user = "root";
    private static $pass = "2005JT10";

    public static function conectar()
    {
        try {
            $conexion = new PDO(
                "mysql:host=" . self::$host .
                ";port=" . self::$port .
                ";dbname=" . self::$dbname .
                ";charset=utf8",
                self::$user,
                self::$pass
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexion;

        } catch (PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }
    }
}