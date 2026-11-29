<?php
declare(strict_types=1);

/**
 * Gestiona movimientos, presupuestos por categoría y balances generales.
 */
class GestorFinanzas
{
    // Entidades y estado financiero acumulado
    /** @var Movimiento[] */
    private array $movimientos = [];

    /** @var array<string, Presupuesto> */
    private array $presupuestos = [];

    public function definirPresupuesto(Presupuesto $presupuesto): void
    {
        $this->presupuestos[strtolower($presupuesto->getCategoria())] = $presupuesto;
    }

    public function registrarMovimiento(Movimiento $movimiento): void
    {
        $this->movimientos[] = $movimiento;
    }

    public function calcularTotalIngresos(): float
    {
        return $this->sumarPorTipo(TipoMovimiento::INGRESO);
    }

    public function calcularTotalGastos(): float
    {
        return $this->sumarPorTipo(TipoMovimiento::GASTO);
    }

    public function calcularBalance(): float
    {
        return $this->calcularTotalIngresos() - $this->calcularTotalGastos();
    }

    public function calcularGastoPorCategoria(string $categoria): float
    {
        $total = 0.0;
        $clave = strtolower($categoria);

        foreach ($this->movimientos as $mov) {
            if ($mov->getTipo() === TipoMovimiento::GASTO && strtolower($mov->getCategoria()) === $clave) {
                $total += $mov->getMonto();
            }
        }

        return $total;
    }

    // Reglas de negocio / validaciones de alertas por exceso de presupuesto
    /** @return string[] */
    public function verificarAlertasPresupuesto(): array
    {
        $alertas = [];
        foreach ($this->presupuestos as $presupuesto) {
            $gastado = $this->calcularGastoPorCategoria($presupuesto->getCategoria());
            if ($presupuesto->excedido($gastado)) {
                $alertas[] = sprintf(
                    'Alerta en %s: gastado $%s de un límite de $%s.',
                    $presupuesto->getCategoria(),
                    number_format($gastado, 2, '.', ','),
                    number_format($presupuesto->getLimiteMensual(), 2, '.', ',')
                );
            }
        }

        return $alertas;
    }

    /** @return Movimiento[] */
    public function obtenerMovimientos(): array
    {
        return $this->movimientos;
    }

    private function sumarPorTipo(TipoMovimiento $tipo): float
    {
        $total = 0.0;
        foreach ($this->movimientos as $mov) {
            if ($mov->getTipo() === $tipo) {
                $total += $mov->getMonto();
            }
        }

        return $total;
    }
}
