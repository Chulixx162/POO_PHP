<?php
declare(strict_types=1);

/**
 * Ejercicio 10: Clase CuentaRegresiva
 * Conceptos clave:
 * - Mutación controlada del estado interno de un objeto a lo largo del tiempo.
 * - Métodos para avanzar, reiniciar y consultar si el proceso finalizó.
 */
class CuentaRegresiva
{
    // Propiedades (estado del objeto)
    public int $valorInicial = 5;
    public int $valorActual = 5;

    // Métodos de control de la cuenta
    public function decrementar(): string
    {
        if ($this->estaTerminada()) {
            return "La cuenta regresiva ya llegó a 0.";
        }

        $this->valorActual--;
        return "Cuenta actual: {$this->valorActual}";
    }

    public function reiniciar(): string
    {
        $this->valorActual = $this->valorInicial;
        return "Cuenta regresiva reiniciada a {$this->valorActual}.";
    }

    // Método de consulta de estado
    public function estaTerminada(): bool
    {
        return $this->valorActual <= 0;
    }
}

// Creación de instancia y asignación de valores
$cuenta = new CuentaRegresiva();
$cuenta->valorInicial = 3;
$cuenta->valorActual = 3;

// Ejecución de pruebas y salida en pantalla
echo "<h3>Cuenta Regresiva</h3><br>\n";
echo "Inicio en: {$cuenta->valorActual}<br>\n";
echo $cuenta->decrementar() . "<br>\n";
echo $cuenta->decrementar() . "<br>\n";
echo $cuenta->decrementar() . "<br>\n";
echo "¿Terminada?: " . ($cuenta->estaTerminada() ? 'Sí' : 'No') . "<br>\n";
echo $cuenta->decrementar() . "<br>\n"; // Intento extra en 0
echo $cuenta->reiniciar() . "<br>\n";
echo "¿Terminada?: " . ($cuenta->estaTerminada() ? 'Sí' : 'No') . "<br>\n";
