<?php 

class Database{

    private \PDO $pdo;

    private static ?Database $instancia = null;

    private function __construct()
    {
        try {
            $dsn = "mysql:host=mysql;dbname=refugio;charset=utf8mb4";

            $this->pdo = new \PDO($dsn, "root", "1234");
        } catch (PDOException $e) {
            die("ERROR: No se pudo establecer una conexión con la base de datos. " . $e->getMessage());
        }
    }


    private function __clone()
    {
    }

    public static function obtenerInstancia(): Database{
        if (self::$instancia == null) {
            self::$instancia = new self();
        }

        return self::$instancia;
    }

    public function conectar(): \PDO{
        return $this->pdo;
    }


}


?>