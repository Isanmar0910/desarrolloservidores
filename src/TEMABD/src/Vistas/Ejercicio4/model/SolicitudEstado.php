<?php

enum SolicitudEstado: string
{
    case Pendiente = 'Pendiente';
    case Aceptada = 'Aceptada';
    case Rechazada = 'Rechazada';
}
