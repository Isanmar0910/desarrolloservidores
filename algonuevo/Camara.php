<?php
declare(strict_types=1);

final class Modelo{

    public readonly int $idModelo;
    public string $nombre;
    public string $fabricante;


    public function __construct(int $identificador, string $nombre, string $fabricante )
    {
        $this->idModelo = $identificador;
        $this->nombre = $nombre;
        $this->fabricante = $fabricante;
    }
}