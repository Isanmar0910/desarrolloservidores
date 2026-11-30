<?php

class RobotRepository
{

    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::obtenerConexion();
    }

    public function obtenerTodos(): array
    {
        $sql = $this->conexion->query("SELECT m.idModelo, m.nombre AS modelo_nombre, m.fabricante AS modelo_fabricante,
                                                r.codigo, r.nombre, r.estado, r.idRobot
                                        FROM modelo m JOIN robot r ON m.idModelo = r.idModelo ORDER BY r.nombre");

        $obj = $sql->fetchAll(\PDO::FETCH_ASSOC);

        $todo = [];
        $factoria = new RobotFactory();

        foreach ($obj as $o) {
            $todo[] = $factoria->crear($o);
        }

        return $todo;
    }
}
