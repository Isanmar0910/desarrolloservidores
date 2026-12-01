<?php


class Animal
{

    private private(set) ?int $idAnimal = null;
    private string $nombre;
    private string $especie;
    private string $raza;
    private int $edad;
    private string $fecha_ingreso;
    private AnimalEstado $estado;

    public function __construct(
        string $nombre,
        string $especie,
        string $raza,
        int $edad,
        string $fecha_ingreso,
        AnimalEstado $estado = AnimalEstado::Disponible,
        ?int $idAnimal = null
    ) {
        $this->idAnimal = $idAnimal;
        $this->nombre = $nombre;
        $this->especie = $especie;
        $this->raza = $raza;
        $this->edad = $edad;
        $this->fecha_ingreso = $fecha_ingreso;
        $this->estado = $estado;
    }

    public function getIdAnimal(): ?int
    {
        return $this->idAnimal;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEspecie(): string
    {
        return $this->especie;
    }

    public function getRaza(): string
    {
        return $this->raza;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function getFechaIngreso(): string
    {
        return $this->fecha_ingreso;
    }

    public function getEstado(): AnimalEstado
    {
        return $this->estado;
    }
}
