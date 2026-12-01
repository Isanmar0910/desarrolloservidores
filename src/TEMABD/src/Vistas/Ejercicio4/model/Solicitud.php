<?php

class Solicitud
{
    private ?int $idSolicitud;
    private int $animal_id;
    private int $adoptante_id;
    private string $fecha;
    private SolicitudEstado $estado;

    public function __construct(
        int $animal_id,
        int $adoptante_id,
        string $fecha,
        SolicitudEstado $estado = SolicitudEstado::Pendiente,
        ?int $idSolicitud = null
    ) {
        $this->idSolicitud = $idSolicitud;
        $this->animal_id = $animal_id;
        $this->adoptante_id = $adoptante_id;
        $this->fecha = $fecha;
        $this->estado = $estado;
    }

    public function getIdSolicitud(): ?int
    {
        return $this->idSolicitud;
    }

    public function getAnimalId(): int
    {
        return $this->animal_id;
    }

    public function getAdoptanteId(): int
    {
        return $this->adoptante_id;
    }

    public function getFecha(): string
    {
        return $this->fecha;
    }

    public function getEstado(): SolicitudEstado
    {
        return $this->estado;
    }
}
