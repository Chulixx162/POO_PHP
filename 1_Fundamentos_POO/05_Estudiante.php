<?php
declare(strict_types=1);
namespace ejercicio5;

/**
 * Ejercicio 05: Clase Estudiante
 * Conceptos clave:
 * - Una clase actúa como plantilla para crear múltiples objetos independientes.
 * - Cada instancia mantiene sus propios valores en sus atributos.
 */
class Estudiante
{
    // Propiedades (estado del objeto)
    public string $nombre = '';
    public string $codigo = '';
    public string $carrera = '';
    public float $promedio = 0.0;

    // Métodos de consulta
    public function mostrarDatos(): string
    {
        return "Código: {$this->codigo} | Nombre: {$this->nombre} | Carrera: {$this->carrera} | Promedio: " . number_format($this->promedio, 2);
    }

    public function tieneHonor(): bool
    {
        return $this->promedio >= 4.5;
    }
}

// Creación de instancias y asignación de valores
$est1 = new Estudiante();
$est1->nombre = 'Laura Gómez';
$est1->codigo = 'EST-101';
$est1->carrera = 'Análisis y Desarrollo de Software';
$est1->promedio = 4.7;

$est2 = new Estudiante();
$est2->nombre = 'Carlos Pérez';
$est2->codigo = 'EST-102';
$est2->carrera = 'Ingeniería de Sistemas';
$est2->promedio = 3.8;

$est3 = new Estudiante();
$est3->nombre = 'Sofía Martínez';
$est3->codigo = 'EST-103';
$est3->carrera = 'Diseño Digital';
$est3->promedio = 4.5;

$estudiantes = [$est1, $est2, $est3];

// Ejecución de pruebas y salida en pantalla
echo "<h3>Listado de Estudiantes</h3><br>\n";
foreach ($estudiantes as $estudiante) {
    $honor = $estudiante->tieneHonor() ? 'Sí (Cuadro de honor)' : 'No';
    echo $estudiante->mostrarDatos() . " | Honor: {$honor}<br>\n";
}
