<?php

require_once "Database.php";

class credencial
{

    public readonly int $idCredencial;
    public readonly int $idUsuario;
    public string $servicio;
    public string $url;
    public string $login;
    public string $clave;

    public static function obtenerTodas(int $idUsuario): array
    {

        $sql = Database::obtenerInstancia()->ejecutar(
            "SELECT * FROM credencial WHERE idUsuario = :id ORDER BY servicio",
            ['id' => $idUsuario]
        );

        $credenciales = $sql->fetchAll(\PDO::FETCH_CLASS, self::class);

        return $credenciales;
    }

    public static function obtenerTotal(int $idUsuario): int
    {
        $sql = Database::obtenerInstancia()->ejecutar(
            "SELECT COUNT(*) FROM credencial WHERE idUsuario = :id",
            ['id' => $idUsuario]
        );

        $total = $sql->fetchColumn();

        return (int) $total;
    }

    public static function obtenerPagina(int $idUser, int $numPag, int $numCred): array
    {

        $offset = ($numPag - 1) * $numCred;

        $sql = Database::obtenerInstancia()->ejecutar("SELECT * FROM credencial WHERE idUsuario = :id 
                                                    ORDER BY servicio, idCredencial 
                                                    LIMIT :numCred OFFSET :numPag;", [
            'id'      => $idUser,
            'numCred' => $numCred,
            'numPag'  => $offset
        ]);
        $credenciales = $sql->fetchAll(\PDO::FETCH_CLASS, self::class);

        return $credenciales;
    }
}
