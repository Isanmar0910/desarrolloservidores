<?php

declare(strict_types=1);

final class Database
{
    private static ?Database $instancia = null;

    private PDO $conexion;

    private function __construct()
    {
        $dsn = getenv('CODEBREAK_DSN');
        $usuario = getenv('CODEBREAK_DB_USER');
        $password = getenv('CODEBREAK_DB_PASSWORD');

        $this->conexion = new PDO($dsn, $usuario, $password);
    }

    private function __clone()
    {
    }

    public static function obtenerInstancia(): Database
    {
        if (self::$instancia === null) {
            self::$instancia = new Database();
        }

        return self::$instancia;
    }

    public function obtenerConexion(): PDO
    {
        return $this->conexion;
    }
}