<?php
declare(strict_types=1);

namespace ProyectosApp\Services;

use ProyectosApp\Models\Proyecto;

/**
 * Genera un reporte legible en HTML/texto del estado del proyecto.
 */
class ReporteConsolaProyecto implements ReporteProyectoInterface
{
    public function generar(Proyecto $proyecto): string
    {
        $lineas = [
            "<strong>Proyecto [{$proyecto->getCodigo()}] {$proyecto->getNombre()}</strong> (Entrega: {$proyecto->getFechaEntrega()})",
            "Integrantes: " . count($proyecto->getEquipo()) . " | Avance: " . number_format($proyecto->calcularPorcentajeAvance(), 1) . "%",
            "<br><strong>Tareas:</strong>",
        ];

        foreach ($proyecto->getTareas() as $tarea) {
            $lineas[] = sprintf(
                "- [%s] %s | Responsable: %s (%s) | %dh | Estado: %s",
                $tarea->getCodigo(),
                $tarea->getTitulo(),
                $tarea->getResponsable()->getNombre(),
                $tarea->getResponsable()->getRol(),
                $tarea->getHorasEstimadas(),
                $tarea->getEstado()->value
            );
        }

        return implode("<br>\n", $lineas);
    }
}
