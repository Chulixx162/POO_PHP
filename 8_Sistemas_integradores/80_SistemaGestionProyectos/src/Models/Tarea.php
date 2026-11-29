<?php
declare(strict_types=1);

namespace ProyectosApp\Models;

use InvalidArgumentException;
use ProyectosApp\Enums\EstadoTarea;

/**
 * Tarea asignada a un integrante dentro de un proyecto.
 */
class Tarea
{
    private EstadoTarea $estado = EstadoTarea::PENDIENTE;

    public function __construct(
        private readonly string $codigo,
        private readonly string $titulo,
        private readonly Integrante $responsable,
        private readonly int $horasEstimadas
    ) {
        // Reglas de negocio / validaciones de estimación positiva
        if ($horasEstimadas <= 0) {
            throw new InvalidArgumentException('Las horas estimadas deben ser mayores a cero.');
        }
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getResponsable(): Integrante
    {
        return $this->responsable;
    }

    public function getHorasEstimadas(): int
    {
        return $this->horasEstimadas;
    }

    public function getEstado(): EstadoTarea
    {
        return $this->estado;
    }

    public function cambiarEstado(EstadoTarea $nuevoEstado): void
    {
        $this->estado = $nuevoEstado;
    }
}
