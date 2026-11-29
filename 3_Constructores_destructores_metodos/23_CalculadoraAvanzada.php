<?php

declare(strict_types=1);

/**
 * Ejercicio 23: Calculadora avanzada
 * Métodos tipados con parámetros: potencia, raíz cuadrada y promedio de un array.
 */
class CalculadoraAvanzada
{
    // Calcula la potencia de una base elevada a un exponente
    public function potencia(float $base, float $exponente): float
    {
        return $base ** $exponente;
    }

    // Calcula la raíz cuadrada validando que el número no sea negativo
    public function raizCuadrada(float $numero): float
    {
        if ($numero < 0) {
            throw new InvalidArgumentException('No se puede calcular la raíz cuadrada de un número negativo.');
        }

        return sqrt($numero);
    }

    /**
     * Calcula el promedio de un arreglo de números.
     *
     * @param array<int, int|float> $numeros
     */
    public function promedio(array $numeros): float
    {
        if ($numeros === []) {
            throw new InvalidArgumentException('El arreglo no puede estar vacío para calcular el promedio.');
        }

        return array_sum($numeros) / count($numeros);
    }
}

// Pruebas de la calculadora
$calc = new CalculadoraAvanzada();

echo '2 elevado a 8 = ' . $calc->potencia(2, 8) . "<br>\n";
echo 'Raíz cuadrada de 144 = ' . $calc->raizCuadrada(144) . "<br>\n";
echo 'Promedio de [10, 20, 30, 40] = ' . $calc->promedio([10, 20, 30, 40]) . "<br>\n";
