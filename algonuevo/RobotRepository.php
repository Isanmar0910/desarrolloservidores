<?php

declare(strict_types=1);

// TODO: conexion, constructor y obtenerTodos()
class RobotRepository {

    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::obtenerInstancia()->obtenerConexion();
    }

    public function obtenerTodos():array{

        $sql = $this->conexion->query("SELECT * FROM robots ORDER BY nombre DESC");
        
        $obj = $sql->fetchAll(\PDO::FETCH_ASSOC);

        $robots = [];

        $factoria = new RobotFactory();

        foreach ($obj as $o) {
            $robots[] = $factoria->crear($o);
        }

        return $robots;
    }
}
