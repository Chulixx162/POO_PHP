<?php
declare(strict_types=1);

namespace ProyectosApp\Models;

use ProyectosApp\Enums\EstadoTarea;

/**
 * Proyecto que agrupa integrantes, tareas y cálculo de progreso.
 */
class Proyecto
{
    // Entidades y estado del equipo y las tareas del proyecto
    /** @var array<string, Integrante> */
    private array $equipo = [];

    /** @var array<string, Tarea> */
    private array $tareas = [];

    public function __construct(
        private readonly string $codigo,
        private readonly string $nombre,
        private readonly string $fechaEntrega
    ) {
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getFechaEntrega(): string
    {
        return $this->fechaEntrega;
    }

    public function agregarIntegrante(Integrante $integrante): void
    {
        $this->equipo[$integrante->getId()] = $integrante;
    }

    public function agregarTarea(Tarea $tarea): void
    {
        $responsable = $tarea->getResponsable();
        if (!isset($this->equipo[$responsable->getId()])) {
            $this->agregarIntegrante($responsable);
        }
        $this->tareas[$tarea->getCodigo()] = $tarea;
    }

    /** @return Integrante[] */
    public function getEquipo(): array
    {
        return array_values($this->equipo);
    }

    /** @return Tarea[] */
    public function getTareas(): array
    {
        return array_values($this->tareas);
    }

    // Reglas de negocio / cálculo de porcentaje de avance
    public function calcularPorcentajeAvance(): float
    {
        if ($this->tareas === []) {
            return 0.0;
        }

        $completadas = 0;
        foreach ($this->tareas as $tarea) {
            if ($tarea->getEstado() === EstadoTarea::COMPLETADA) {
                $completadas++;
            }
        }

        return ($completadas / count($this->tareas)) * 100;
    }
}
