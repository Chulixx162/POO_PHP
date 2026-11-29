<?php
declare(strict_types=1);

/**
 * Ejercicio 20: SistemaSaldo
 * Conceptos clave:
 * - Encapsulamiento de saldo, límite diario de retiros e historial de movimientos.
 * - Solo los métodos internos autorizados modifican el historial y los acumulados.
 */
class SistemaSaldo
{
    // Atributos privados (encapsulados)
    private string $usuario = '';
    private float $saldo = 0.0;
    private float $limiteDiario = 500000.0;
    private float $retiradoHoy = 0.0;
    /** @var array<int, string> */
    private array $historial = [];

    // Configuración inicial
    public function configurar(string $usuario, float $limiteDiario): void
    {
        $this->usuario = trim($usuario);
        if ($limiteDiario > 0) {
            $this->limiteDiario = $limiteDiario;
        }
    }

    // Métodos de operación con validación
    public function recargar(float $monto): string
    {
        if ($monto <= 0) {
            return "Error: El monto de recarga debe ser mayor a 0.";
        }

        $this->saldo += $monto;
        $this->registrarMovimiento("Recarga: +$" . number_format($monto, 2));
        return "Recarga exitosa. Saldo actual: $" . number_format($this->saldo, 2);
    }

    public function gastar(float $monto): string
    {
        if ($monto <= 0) {
            return "Error: El monto a gastar debe ser mayor a 0.";
        }

        if ($monto > $this->saldo) {
            return "Error: Saldo insuficiente (disponible: $" . number_format($this->saldo, 2) . ").";
        }

        if (($this->retiradoHoy + $monto) > $this->limiteDiario) {
            $disponibleHoy = $this->limiteDiario - $this->retiradoHoy;
            return "Error: Supera el límite diario. Cupo restante hoy: $" . number_format($disponibleHoy, 2);
        }

        $this->saldo -= $monto;
        $this->retiradoHoy += $monto;
        $this->registrarMovimiento("Gasto: -$" . number_format($monto, 2));
        return "Operación exitosa. Saldo restante: $" . number_format($this->saldo, 2);
    }

    // Método interno para el historial
    private function registrarMovimiento(string $descripcion): void
    {
        $this->historial[] = $descripcion . " | Saldo: $" . number_format($this->saldo, 2);
    }

    // Métodos de consulta
    public function getSaldo(): float
    {
        return $this->saldo;
    }

    /** @return array<int, string> */
    public function getHistorial(): array
    {
        return $this->historial;
    }
}

// Creación de instancia y configuración inicial
$billetera = new SistemaSaldo();
$billetera->configurar('Camila', 300000.0);

// Ejecución de pruebas y salida en pantalla
echo "<h3>Sistema de Saldo y Límite Diario</h3><br>\n";
echo $billetera->recargar(400000) . "<br>\n";
echo $billetera->gastar(200000) . "<br>\n";
echo $billetera->gastar(150000) . "<br>\n"; // Supera límite diario de 300,000
echo $billetera->gastar(50000) . "<br>\n";  // Válido (total hoy = 250,000)
echo "Saldo final: $" . number_format($billetera->getSaldo(), 2) . "<br>\n";

echo "<h4>Historial de movimientos:</h4><br>\n";
foreach ($billetera->getHistorial() as $indice => $movimiento) {
    echo ($indice + 1) . ". {$movimiento}<br>\n";
}
