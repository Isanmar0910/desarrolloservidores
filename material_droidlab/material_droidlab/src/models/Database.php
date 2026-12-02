<?php 

class Database
{
    private static ?Database $instancia = null;
    private PDO $conexion;

    private function __construct()
    {
        $dsn = 'mysql:host=db;dbname=droidlab;charset=utf8mb4';
        $usuario = 'root';
        $clave = 'root';

        $this->conexion = new PDO($dsn, $usuario, $clave);
    }

    private function __clone()
    {
    }

    public static function obtenerConexion(): PDO
    {
        if (self::$instancia === null) {
            self::$instancia = new Database();
        }

        return self::$instancia->conexion;
    }
}

?>