<?php
declare(strict_types=1);

/**
 * Ejercicio 03: Clase Calculadora
 * Conceptos clave:
 * - Definición de clase y métodos con tipos estrictos.
 * - Uso de $this para acceder a propiedades o métodos internos de la instancia.
 * - Manejo de errores básicos (división por cero).
 */
class Calculadora
{
    // Propiedades (estado del objeto)
    public string $marca = 'Genérica';

    // Métodos de operación aritmética
    public function sumar(float $a, float $b): float
    {
        return $a + $b;
    }

    public function restar(float $a, float $b): float
    {
        return $a - $b;
    }

    public function multiplicar(float $a, float $b): float
    {
        return $a * $b;
    }

    // Retorna float o string en caso de intentar dividir por cero
    public function dividir(float $a, float $b): float|string
    {
        if ($b === 0.0) {
            return "Error: No se puede dividir entre cero (calculadora {$this->marca}).";
        }

        return $a / $b;
    }
}

// Creación de instancia y asignación de valores
$calc = new Calculadora();
$calc->marca = 'Casio FX';

// Ejecución de pruebas y salida en pantalla
echo "<h3>Calculadora ({$calc->marca})</h3><br>\n";
echo "Suma (15 + 7): " . $calc->sumar(15, 7) . "<br>\n";
echo "Resta (15 - 7): " . $calc->restar(15, 7) . "<br>\n";
echo "Multiplicación (6 * 8): " . $calc->multiplicar(6, 8) . "<br>\n";
echo "División (20 / 4): " . $calc->dividir(20, 4) . "<br>\n";
echo "División por cero (20 / 0): " . $calc->dividir(20, 0) . "<br>\n";
