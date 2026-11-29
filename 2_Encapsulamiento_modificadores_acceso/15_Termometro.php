<?php
declare(strict_types=1);

/**
 * Ejercicio 15: Termometro
 * Conceptos clave:
 * - Atributo private ($temperaturaCelsius) accesible únicamente mediante métodos controlados.
 * - Validación física (no permitir temperaturas inferiores al cero absoluto: -273.15 °C).
 * - Métodos de conversión calculados a partir del estado interno.
 */
class Termometro
{
    // Constante y atributo privado (encapsulado)
    private const CERO_ABSOLUTO = -273.15;
    private float $temperaturaCelsius = 0.0;

    // Getter y setter con validación física
    public function setTemperaturaCelsius(float $celsius): string
    {
        if ($celsius < self::CERO_ABSOLUTO) {
            return "Error: {$celsius} °C está por debajo del cero absoluto (" . self::CERO_ABSOLUTO . " °C).";
        }

        $this->temperaturaCelsius = $celsius;
        return "Temperatura establecida en {$this->temperaturaCelsius} °C.";
    }

    public function getTemperaturaCelsius(): float
    {
        return $this->temperaturaCelsius;
    }

    // Métodos de conversión de temperatura
    public function obtenerFahrenheit(): float
    {
        return round(($this->temperaturaCelsius * 9 / 5) + 32, 2);
    }

    public function obtenerKelvin(): float
    {
        return round($this->temperaturaCelsius + 273.15, 2);
    }
}

// Creación de instancia
$termometro = new Termometro();

// Ejecución de pruebas y salida en pantalla
echo "<h3>Termómetro Digital</h3><br>\n";
echo $termometro->setTemperaturaCelsius(-300.0) . "<br>\n"; // Inválido
echo $termometro->setTemperaturaCelsius(25.0) . "<br>\n";
echo "Celsius: {$termometro->getTemperaturaCelsius()} °C<br>\n";
echo "Fahrenheit: {$termometro->obtenerFahrenheit()} °F<br>\n";
echo "Kelvin: {$termometro->obtenerKelvin()} K<br>\n";
