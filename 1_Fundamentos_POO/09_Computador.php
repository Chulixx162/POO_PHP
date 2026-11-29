<?php
declare(strict_types=1);

/**
 * Ejercicio 09: Clase Computador
 * Conceptos clave:
 * - Objeto con múltiples atributos de distintos tipos (string, int, bool).
 * - Métodos que modifican el estado interno y validan precondiciones.
 */
class Computador
{
    // Propiedades (estado del objeto)
    public string $marca = '';
    public string $procesador = '';
    public int $ramGB = 0;
    public int $almacenamientoGB = 0;
    public bool $encendido = false;

    // Métodos de operación y control
    public function encender(): string
    {
        if ($this->encendido) {
            return "El computador {$this->marca} ya está encendido.";
        }

        $this->encendido = true;
        return "El computador {$this->marca} se ha encendido.";
    }

    public function apagar(): string
    {
        if (!$this->encendido) {
            return "El computador {$this->marca} ya está apagado.";
        }

        $this->encendido = false;
        return "El computador {$this->marca} se ha apagado.";
    }

    public function mejorarRam(int $ramAdicionalGB): string
    {
        if ($ramAdicionalGB <= 0) {
            return "La cantidad de RAM adicional debe ser mayor a 0 GB.";
        }

        $this->ramGB += $ramAdicionalGB;
        return "RAM mejorada en +{$ramAdicionalGB} GB. Total actual: {$this->ramGB} GB.";
    }

    // Método de consulta
    public function mostrarEspecificaciones(): string
    {
        $estado = $this->encendido ? 'Encendido' : 'Apagado';
        return "PC {$this->marca} | CPU: {$this->procesador} | RAM: {$this->ramGB} GB | Disco: {$this->almacenamientoGB} GB | Estado: {$estado}";
    }
}

// Creación de instancia y asignación de valores
$pc = new Computador();
$pc->marca = 'Lenovo ThinkPad';
$pc->procesador = 'Intel Core i7';
$pc->ramGB = 16;
$pc->almacenamientoGB = 512;

// Ejecución de pruebas y salida en pantalla
echo "<h3>Especificaciones y Control de PC</h3><br>\n";
echo $pc->mostrarEspecificaciones() . "<br>\n";
echo $pc->encender() . "<br>\n";
echo $pc->encender() . "<br>\n";
echo $pc->mejorarRam(16) . "<br>\n";
echo $pc->mostrarEspecificaciones() . "<br>\n";
echo $pc->apagar() . "<br>\n";
