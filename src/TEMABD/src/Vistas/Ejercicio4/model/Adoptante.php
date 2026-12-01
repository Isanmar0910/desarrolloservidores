<?php

class Adoptante
{
    private ?int $idAdoptante;
    private string $nombre;
    private string $apellidos;
    private string $telefono;
    private string $email;

    public function __construct(
        string $nombre,
        string $apellidos,
        string $telefono,
        string $email,
        ?int $idAdoptante = null
    ) {
        $this->idAdoptante = $idAdoptante;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->telefono = $telefono;
        $this->email = $email;
    }
}
