<?php

class Conexion
{

    private const DATABASE_NAME = "vinilos";
    private const DATABASE_USER = "root";
    private const DATABASE_PASS = "1234";


    private \PDO $pdo;

    public function conectar():PDO
    {
        try {
            $dsn = "mysql:host=db;dbname=" . self::DATABASE_NAME . ";charset=utf8mb4";
            $this->pdo = new \PDO($dsn, self::DATABASE_USER, self::DATABASE_PASS);

            return  $this->pdo;

        } catch (\PDOException $pdoe) {
            throw new \RuntimeException("**ERROR: No se pudo establecer una conexión con la base de datos.");
        }
    }
}
