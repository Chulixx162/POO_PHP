<?php
declare(strict_types=1);

/**
 * Ejercicio 75: Sistema de Gestión de Empleados
 */
// Carga de dependencias
require_once __DIR__ . '/Departamento.php';
require_once __DIR__ . '/EmpleadoAbstracto.php';
require_once __DIR__ . '/EmpleadoPlanta.php';
require_once __DIR__ . '/EmpleadoContratista.php';
require_once __DIR__ . '/GestorNomina.php';

// Flujo principal de demostración: departamentos, nómina y reporte
$deptoTI = new Departamento('TI', 'Tecnología');
$deptoDiseno = new Departamento('DIS', 'Diseño UX/UI');

$nomina = new GestorNomina();
$nomina->agregarEmpleado(new EmpleadoPlanta('E01', 'Andrés Mejía', 'Arquitecto Backend', $deptoTI, 5200000, 600000));
$nomina->agregarEmpleado(new EmpleadoContratista('E02', 'Paula Navarro', 'Diseñadora Senior', $deptoDiseno, 75000, 60));

echo "<h3>Ejercicio 75: Sistema de Gestión de Empleados</h3><br>\n";
foreach ($nomina->generarReporte() as $linea) {
    echo $linea . "<br>\n";
}
echo "<br><strong>Costo total nómina: \$" . number_format($nomina->calcularCostoTotal(), 2, '.', ',') . "</strong><br>\n";
