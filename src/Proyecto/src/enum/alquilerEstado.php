<?php

namespace App\Enums;

enum alquilerEstado: string
{
    case ACTIVO = 'activo';
    case FINALIZADO = 'finalizado';
    case RETRASADO = 'retrasado';

    public function descripcion(): string
    {
        return match ($this) {
            self::ACTIVO => 'Equipo en alquiler',
            self::FINALIZADO => 'Equipo ya devuelto',
            self::RETRASADO => 'Devolución fuera de plazo',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ACTIVO => 'text-bg-success',
            self::FINALIZADO => 'text-bg-secondary',
            self::RETRASADO => 'text-bg-danger',
        };
    }
}