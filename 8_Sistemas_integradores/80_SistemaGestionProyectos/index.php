<?php
declare(strict_types=1);

/**
 * Ejercicio 80: Sistema de Gestión de Proyectos (POO, SOLID, Namespaces y Autoloader)
 */
// Carga de dependencias vía autoloader PSR-4 y namespaces
require_once __DIR__ . '/autoload.php';

use ProyectosApp\Enums\EstadoTarea;
use ProyectosApp\Models\Integrante;
use ProyectosApp\Models\Proyecto;
use ProyectosApp\Models\Tarea;
use ProyectosApp\Services\ReporteConsolaProyecto;

// Flujo principal de demostración: equipo, tareas, estados y reporte
$lider = new Integrante('INT-01', 'Laura Mendoza', 'Tech Lead');
$dev = new Integrante('INT-02', 'Sebastián Gil', 'Backend PHP');
$qa = new Integrante('INT-03', 'Mariana López', 'QA Automation');

$proyecto = new Proyecto('PRY-2026', 'Plataforma E-Learning ADSO', '2026-12-15');

$t1 = new Tarea('T-01', 'Diseño de arquitectura modular', $lider, 8);
$t2 = new Tarea('T-02', 'Implementación de API REST', $dev, 20);
$t3 = new Tarea('T-03', 'Pruebas de integración', $qa, 12);

$proyecto->agregarTarea($t1);
$proyecto->agregarTarea($t2);
$proyecto->agregarTarea($t3);

$t1->cambiarEstado(EstadoTarea::COMPLETADA);
$t2->cambiarEstado(EstadoTarea::EN_PROGRESO);

$reporte = new ReporteConsolaProyecto();

echo "<h3>Ejercicio 80: Sistema de Gestión de Proyectos</h3><br>\n";
echo $reporte->generar($proyecto) . "<br>\n";
