<?php
declare(strict_types=1);

namespace ProyectosApp\Services;

use ProyectosApp\Models\Proyecto;

/**
 * Contrato para generadores de reportes de proyectos (DIP/OCP).
 */
interface ReporteProyectoInterface
{
    public function generar(Proyecto $proyecto): string;
}
