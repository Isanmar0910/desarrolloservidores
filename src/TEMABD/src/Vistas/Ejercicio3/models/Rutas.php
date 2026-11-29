<?php

require_once __DIR__ . '/../config/Database.php';

class Ruta
{
    public ?int $identificador;
    public string $nombre;
    public string $localidad;
    public float $distancia;
    public int $desnivel;
    public string $dificultad;

    public static function consultarRutas(): array
    {
        $pdo = conectar();

        $sql = $pdo->query("SELECT * FROM ruta ORDER BY nombre ASC;");

        return $sql->fetchAll(\PDO::FETCH_CLASS, Ruta::class);
    }

    public static function filtroRutas(string $dificultad): array
    {
        $pdo = conectar();

        $sql = $pdo->prepare("SELECT * FROM ruta WHERE dificultad = :dif;");
        $sql->bindParam(":dif", $dificultad, \PDO::PARAM_STR);
        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_CLASS, Ruta::class);
    }

    public static function consultar(int $id): ?Ruta
    {
        $pdo = conectar();

        $sql = $pdo->prepare("SELECT * FROM ruta WHERE identificador = :id;");
        $sql->bindParam(":id", $id, \PDO::PARAM_INT);
        $sql->execute();

        $ruta = $sql->fetchObject(Ruta::class);

        return $ruta ?: null;
    }
}