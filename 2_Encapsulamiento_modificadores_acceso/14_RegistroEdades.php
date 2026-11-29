<?php
declare(strict_types=1);

/**
 * Ejercicio 14: RegistroEdades
 * Conceptos clave:
 * - Restricción de valores permitidos en propiedades privadas (rango 0 a 120).
 * - Lógica derivada (categoría etaria) encapsulada en un método de la clase.
 */
class RegistroEdades
{
    // Atributos privados (encapsulados)
    private string $nombre = '';
    private int $edad = 0;

    // Getters y setters con validación
    public function setNombre(string $nombre): void
    {
        $this->nombre = trim($nombre);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setEdad(int $edad): string
    {
        if ($edad < 0 || $edad > 120) {
            return "Error: La edad ({$edad}) debe estar entre 0 y 120 años.";
        }

        $this->edad = $edad;
        return "Edad de {$this->nombre} registrada en {$this->edad} años.";
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    // Método de consulta derivada
    public function obtenerCategoriaEtaria(): string
    {
        return match (true) {
            $this->edad <= 11 => 'Niño/a',
            $this->edad <= 17 => 'Adolescente',
            $this->edad <= 59 => 'Adulto/a',
            default => 'Adulto/a mayor',
        };
    }
}

// Creación de instancia y asignación de valores
$persona = new RegistroEdades();
$persona->setNombre('Mateo');

// Ejecución de pruebas y salida en pantalla
echo "<h3>Registro de Edades</h3><br>\n";
echo $persona->setEdad(-5) . "<br>\n";  // Inválido
echo $persona->setEdad(135) . "<br>\n"; // Inválido
echo $persona->setEdad(15) . "<br>\n";
echo "Categoría: {$persona->obtenerCategoriaEtaria()}<br>\n";
echo $persona->setEdad(65) . "<br>\n";
echo "Categoría: {$persona->obtenerCategoriaEtaria()}<br>\n";
