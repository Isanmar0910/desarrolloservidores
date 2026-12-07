<?php

namespace App;

class Database
{
    private static ?Database $instancia = null;
    private \PDO $conexion;

    public private(set) int $consultas = 0;

    private function __construct()
    {
        $dsn = "mysql:host=db;dbname=photolab;charset=utf8mb4";

        $this->conexion = new \PDO($dsn, "photolab", "photolab", [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        ]);
    }

    private function __clone() {}

    public static function instancia(): Database
    {
        if (self::$instancia == null) {
            self::$instancia = new self();
        }

        return self::$instancia;
    }

    public function ejecutar(string $sql, ?array $array = null): \PDOStatement
    {
        $sentencia = $this->conexion->prepare($sql);

        if ($array != null) {
            foreach ($array as $a => $valor) {
                $tipo = match (true) {
                    is_int($valor) => \PDO::PARAM_INT,
                    is_bool($valor) => \PDO::PARAM_BOOL,
                    is_null($valor) => \PDO::PARAM_NULL,
                    default => \PDO::PARAM_STR,
                };

                $sentencia->bindValue($a, $valor, $tipo);
            }
        }

        if ($sentencia->execute()) {
            $this->consultas++;
        }

        return $sentencia;
    }

    public function ultimoIdentificador(): int
    {
        return (int) $this->conexion->lastInsertId();
    }
}