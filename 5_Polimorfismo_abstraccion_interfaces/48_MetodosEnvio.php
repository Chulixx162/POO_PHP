<?php

declare(strict_types=1);

/**
 * Ejercicio 48: Métodos de envío
 * Patrón: Contratos mediante interfaces.
 * EnvioInterface garantiza que cualquier proveedor de logística pueda calcular
 * su costo y estimar los días de entrega bajo un mismo contrato.
 */

// Contrato (interfaz) común
interface EnvioInterface
{
    public function calcularCosto(float $pesoKg): float;

    public function estimarDiasEntrega(): int;

    public function obtenerServicio(): string;
}

// Implementación concreta
class EnvioEstandar implements EnvioInterface
{
    public function calcularCosto(float $pesoKg): float
    {
        return 5.0 + ($pesoKg * 1.5);
    }

    public function estimarDiasEntrega(): int
    {
        return 5;
    }

    public function obtenerServicio(): string
    {
        return 'Envío Estándar';
    }
}

// Implementación concreta
class EnvioExpress implements EnvioInterface
{
    public function calcularCosto(float $pesoKg): float
    {
        return 12.0 + ($pesoKg * 3.0);
    }

    public function estimarDiasEntrega(): int
    {
        return 1;
    }

    public function obtenerServicio(): string
    {
        return 'Envío Express';
    }
}

// Implementación concreta
class EnvioInternacional implements EnvioInterface
{
    public function __construct(
        private string $paisDestino
    ) {
    }

    public function calcularCosto(float $pesoKg): float
    {
        return 30.0 + ($pesoKg * 8.5);
    }

    public function estimarDiasEntrega(): int
    {
        return 10;
    }

    public function obtenerServicio(): string
    {
        return "Envío Internacional ({$this->paisDestino})";
    }
}

// Pruebas e instanciación
$pesoPaquete = 4.2;
/** @var EnvioInterface[] $opciones */
$opciones = [
    new EnvioEstandar(),
    new EnvioExpress(),
    new EnvioInternacional('España'),
];

echo "Opciones de envío para paquete de {$pesoPaquete} kg:<br>\n";
foreach ($opciones as $envio) {
    $costo = number_format($envio->calcularCosto($pesoPaquete), 2);
    $dias = $envio->estimarDiasEntrega();
    echo "{$envio->obtenerServicio()} -> Costo: \${$costo} | Entrega estimada: {$dias} día(s)<br>\n";
}
