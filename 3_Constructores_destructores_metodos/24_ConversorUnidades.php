<?php

declare(strict_types=1);

/**
 * Ejercicio 24: Conversor de unidades
 * Métodos con valores de retorno tipados para conversiones comunes.
 */
class ConversorUnidades
{
    // Constantes de factores de conversión
    private const float FACTOR_KM_A_MILLAS = 0.621371;
    private const float FACTOR_KG_A_LIBRAS = 2.20462;

    // Convierte kilómetros a millas
    public function kmAMillas(float $kilometros): float
    {
        return round($kilometros * self::FACTOR_KM_A_MILLAS, 4);
    }

    // Convierte grados Celsius a Fahrenheit
    public function celsiusAFahrenheit(float $celsius): float
    {
        return round(($celsius * 9 / 5) + 32, 2);
    }

    // Convierte kilogramos a libras
    public function kgALibras(float $kilogramos): float
    {
        return round($kilogramos * self::FACTOR_KG_A_LIBRAS, 4);
    }
}

// Pruebas de conversión
$conversor = new ConversorUnidades();

echo '10 km en millas = ' . $conversor->kmAMillas(10) . "<br>\n";
echo '25 °C en Fahrenheit = ' . $conversor->celsiusAFahrenheit(25) . " °F<br>\n";
echo '70 kg en libras = ' . $conversor->kgALibras(70) . " lb<br>\n";
