<?php
declare(strict_types=1);

/**
 * Ejercicio 72: Sistema de Finanzas Personales
 */
// Carga de dependencias
require_once __DIR__ . '/TipoMovimiento.php';
require_once __DIR__ . '/Movimiento.php';
require_once __DIR__ . '/Presupuesto.php';
require_once __DIR__ . '/GestorFinanzas.php';

// Flujo principal de demostración: presupuestos, movimientos y balance
$finanzas = new GestorFinanzas();
$finanzas->definirPresupuesto(new Presupuesto('Alimentación', 600000));
$finanzas->definirPresupuesto(new Presupuesto('Entretenimiento', 200000));

$finanzas->registrarMovimiento(new Movimiento(TipoMovimiento::INGRESO, 'Salario', 'Nómina mensual', 3200000, '2026-11-01'));
$finanzas->registrarMovimiento(new Movimiento(TipoMovimiento::INGRESO, 'Freelance', 'Diseño web', 550000, '2026-11-08'));
$finanzas->registrarMovimiento(new Movimiento(TipoMovimiento::GASTO, 'Alimentación', 'Mercado quincenal', 420000, '2026-11-05'));
$finanzas->registrarMovimiento(new Movimiento(TipoMovimiento::GASTO, 'Entretenimiento', 'Concierto y cine', 260000, '2026-11-12'));
$finanzas->registrarMovimiento(new Movimiento(TipoMovimiento::GASTO, 'Transporte', 'Recarga tarjeta', 120000, '2026-11-14'));

echo "<h3>Ejercicio 72: Sistema de Finanzas Personales</h3><br>\n";

foreach ($finanzas->obtenerMovimientos() as $mov) {
    echo sprintf(
        "[%s] %s (%s) - %s: \$%s<br>\n",
        $mov->getFecha(),
        $mov->getTipo()->value,
        $mov->getCategoria(),
        $mov->getDescripcion(),
        number_format($mov->getMonto(), 2, '.', ',')
    );
}

echo "<br>Total Ingresos: \$" . number_format($finanzas->calcularTotalIngresos(), 2, '.', ',') . "<br>\n";
echo "Total Gastos: \$" . number_format($finanzas->calcularTotalGastos(), 2, '.', ',') . "<br>\n";
echo "<strong>Balance Neto: \$" . number_format($finanzas->calcularBalance(), 2, '.', ',') . "</strong><br>\n";

$alertas = $finanzas->verificarAlertasPresupuesto();
if ($alertas !== []) {
    echo "<br>Alertas de presupuesto:<br>\n";
    foreach ($alertas as $alerta) {
        echo $alerta . "<br>\n";
    }
}
