<?php

class Robot
{

    public private(set) ?int $idRobot = null;
    public readonly string $codigo;

    public string $nombre {
        set {
            if (trim($value) === '') {
                throw new InvalidArgumentException("No puedes dejarlo en blanco");
            }
            $this->nombre = $value;
        }
    }

    public Modelo $modelo;
    public EstadoRobot $estado;

    public function __construct(string $codigo, string $nombre, Modelo $modelo, ?EstadoRobot $estado = EstadoRobot::OPERATIVO, ?int $id = null)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->modelo = $modelo;
        $this->estado = $estado ?? EstadoRobot::OPERATIVO;
        $this->idRobot = $id;
    }
}
