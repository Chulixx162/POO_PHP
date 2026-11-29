<?php
declare(strict_types=1);

/**
 * Estados posibles de una habitación de hotel.
 */
enum EstadoHabitacion: string
{
    case DISPONIBLE = 'Disponible';
    case OCUPADA = 'Ocupada';
    case MANTENIMIENTO = 'En mantenimiento';
}
