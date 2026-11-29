<?php

function conectar(): PDO
{
    try {
        static $pdo = null;
        if ($pdo === null) {

            $dsn = "mysql:host=db;dbname=senderismo;charset=utf8mb4";
            $pdo = new PDO($dsn, "root", "1234");
        }

        return $pdo;
    } catch (\PDOException $pdoe) {
        throw new \RuntimeException("**ERROR: No se pudo establecer una conexión con la base de datos. " . $pdoe->getMessage());
    }
}
