<?php
declare(strict_types=1);

/**
 * Ejercicio 61: Calculadora modular
 * Conceptos clave:
 * - Separación de responsabilidades (lógica de negocio vs. presentación/formateo).
 * - Cohesión: la clase de cálculo solo opera; el formateador solo formatea.
 * - Composición simple para coordinar el flujo sin mezclar capas.
 */
// Responsabilidad única: operaciones aritméticas puras
class OperacionesMatematicas
{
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

    public function dividir(float $a, float $b): float
    {
        if ($b === 0.0) {
            throw new InvalidArgumentException('No se puede dividir entre cero.');
        }

        return $a / $b;
    }

    public function potencia(float $base, float $exponente): float
    {
        return $base ** $exponente;
    }
}

// Responsabilidad única: formateo de números y resultados para presentación
class FormateadorResultado
{
    public function __construct(
        private readonly int $decimales = 2
    ) {
    }

    public function formatearNumero(float $valor): string
    {
        return number_format($valor, $this->decimales, '.', ',');
    }

    public function formatearOperacion(string $simbolo, float $a, float $b, float $resultado): string
    {
        return sprintf(
            '%s %s %s = %s',
            $this->formatearNumero($a),
            $simbolo,
            $this->formatearNumero($b),
            $this->formatearNumero($resultado)
        );
    }
}

// Composición e inyección de dependencias por constructor
class CalculadoraModular
{
    public function __construct(
        private readonly OperacionesMatematicas $operaciones,
        private readonly FormateadorResultado $formateador
    ) {
    }

    // Orquestación de operaciones y manejo de operación no soportada
    public function ejecutar(string $operacion, float $a, float $b): string
    {
        return match ($operacion) {
            '+' => $this->formateador->formatearOperacion('+', $a, $b, $this->operaciones->sumar($a, $b)),
            '-' => $this->formateador->formatearOperacion('-', $a, $b, $this->operaciones->restar($a, $b)),
            '*' => $this->formateador->formatearOperacion('*', $a, $b, $this->operaciones->multiplicar($a, $b)),
            '/' => $this->formateador->formatearOperacion('/', $a, $b, $this->operaciones->dividir($a, $b)),
            '^' => $this->formateador->formatearOperacion('^', $a, $b, $this->operaciones->potencia($a, $b)),
            default => throw new InvalidArgumentException("Operación no soportada: {$operacion}"),
        };
    }
}

// --- Demostración ---
$calculadora = new CalculadoraModular(
    new OperacionesMatematicas(),
    new FormateadorResultado(2)
);

echo "<h3>Ejercicio 61: Calculadora Modular</h3><br>\n";
echo $calculadora->ejecutar('+', 1250.5, 349.75) . "<br>\n";
echo $calculadora->ejecutar('-', 500, 123.45) . "<br>\n";
echo $calculadora->ejecutar('*', 18.5, 4) . "<br>\n";
echo $calculadora->ejecutar('/', 100, 3) . "<br>\n";
echo $calculadora->ejecutar('^', 2, 8) . "<br>\n";

// Manejo de excepciones en tiempo de ejecución
try {
    echo $calculadora->ejecutar('/', 10, 0) . "<br>\n";
} catch (InvalidArgumentException $e) {
    echo "Error controlado: {$e->getMessage()}<br>\n";
}
