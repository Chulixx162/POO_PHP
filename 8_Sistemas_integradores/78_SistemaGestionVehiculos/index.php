<?php
declare(strict_types=1);

/**
 * Ejercicio 78: Sistema de Gestión de Vehículos
 */
// Carga de dependencias
require_once __DIR__ . '/MantenibleInterface.php';
require_once __DIR__ . '/Propietario.php';
require_once __DIR__ . '/RegistroMantenimiento.php';
require_once __DIR__ . '/Vehiculo.php';
require_once __DIR__ . '/Automovil.php';
require_once __DIR__ . '/Motocicleta.php';

// Flujo principal de demostración: registro polimórfico de mantenimientos
$propietario = new Propietario('CC-52999111', 'Elena Quintero', '3115558899');

$vehiculos = [
    new Automovil('ABC-123', 'Mazda', 2023, $propietario, 25000, 4),
    new Motocicleta('XYZ-98A', 'Yamaha', 2024, $propietario, 8500, 250),
];

echo "<h3>Ejercicio 78: Sistema de Gestión de Vehículos</h3><br>\n";

foreach ($vehiculos as $vehiculo) {
    $vehiculo->registrarMantenimiento(new RegistroMantenimiento(
        '2026-11-20',
        $vehiculo instanceof Automovil ? 25500 : 8800,
        $vehiculo->obtenerChecklistMantenimiento(),
        $vehiculo->calcularCostoMantenimiento()
    ));

    echo "<strong>{$vehiculo->obtenerTipo()}</strong> - Placa: {$vehiculo->getPlaca()} ({$vehiculo->getMarca()} {$vehiculo->getAnio()})<br>\n";
    echo "Propietario: {$vehiculo->getPropietario()->getNombre()}<br>\n";
    foreach ($vehiculo->getMantenimientos() as $registro) {
        echo "- " . $registro->obtenerResumen() . "<br>\n";
    }
    echo "<br>\n";
}
