<?php

namespace enum;

enum equipoCategoria: string
{
    case CAMARA = 'camara';
    case OBJETIVO = 'objetivo';
    case FLASH = 'flash';
    case ESTABILIZADOR = 'estabilizador';
    case TRIPODE = 'tripode';

    public function descripcion(): string
    {
        return match ($this) {
            self::CAMARA => 'Cámara',
            self::OBJETIVO => 'Objetivo',
            self::FLASH => 'Flash',
            self::ESTABILIZADOR => 'Estabilizador',
            self::TRIPODE => 'Trípode',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CAMARA => 'text-bg-primary',
            self::OBJETIVO => 'text-bg-success',
            self::FLASH => 'text-bg-warning',
            self::ESTABILIZADOR => 'text-bg-info',
            self::TRIPODE => 'text-bg-secondary',
        };
    }

}
