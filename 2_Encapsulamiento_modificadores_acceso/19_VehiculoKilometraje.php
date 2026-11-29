<?php
declare(strict_types=1);

/**
 * Ejercicio 19: VehiculoKilometraje
 * Conceptos clave:
 * - Protección de integridad de datos: el odómetro/kilometraje solo puede avanzar.
 * - Impide manipulaciones externas que reduzcan el kilometraje registrado.
 */
class VehiculoKilometraje
{
    // Atributos privados (encapsulados)
    private string $placa = '';
    private float $kilometraje = 0.0;

    // Getters y setters
    public function setPlaca(string $placa): void
    {
        $this->placa = strtoupper(trim($placa));
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getKilometraje(): float
    {
        return $this->kilometraje;
    }

    // Métodos de registro con validación de integridad
    public function registrarRecorrido(float $kilometros): string
    {
        if ($kilometros <= 0) {
            return "Error: Los kilómetros recorridos deben ser mayores a 0 (valor recibido: {$kilometros}).";
        }

        $this->kilometraje += $kilometros;
        return "Recorrido registrado (+{$kilometros} km). Kilometraje actual de {$this->placa}: {$this->kilometraje} km.";
    }

    public function actualizarKilometrajeTotal(float $nuevoTotal): string
    {
        if ($nuevoTotal < $this->kilometraje) {
            return "Error: No se puede disminuir el kilometraje (actual: {$this->kilometraje} km, intento: {$nuevoTotal} km).";
        }

        $this->kilometraje = $nuevoTotal;
        return "Kilometraje actualizado a {$this->kilometraje} km.";
    }
}

// Creación de instancia y asignación de valores
$vehiculo = new VehiculoKilometraje();
$vehiculo->setPlaca('KLM-456');

// Ejecución de pruebas y salida en pantalla
echo "<h3>Control de Kilometraje ({$vehiculo->getPlaca()})</h3><br>\n";
echo $vehiculo->registrarRecorrido(120.5) . "<br>\n";
echo $vehiculo->registrarRecorrido(-30) . "<br>\n";            // Inválido
echo $vehiculo->actualizarKilometrajeTotal(50.0) . "<br>\n";   // Inválido (menor al actual)
echo $vehiculo->actualizarKilometrajeTotal(250.0) . "<br>\n";  // Válido
echo "Kilometraje final: {$vehiculo->getKilometraje()} km<br>\n";
