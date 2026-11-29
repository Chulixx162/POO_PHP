<?php
declare(strict_types=1);

/**
 * Estados del ciclo de vida de un ticket de soporte.
 */
enum EstadoTicket: string
{
    case ABIERTO = 'Abierto';
    case EN_ATENCION = 'En atención';
    case RESUELTO = 'Resuelto';
    case CERRADO = 'Cerrado';
}
