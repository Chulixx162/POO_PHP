<?php
declare(strict_types=1);

namespace ProyectosApp\Enums;

/**
 * Estados de avance de una tarea.
 */
enum EstadoTarea: string
{
    case PENDIENTE = 'Pendiente';
    case EN_PROGRESO = 'En progreso';
    case COMPLETADA = 'Completada';
}
