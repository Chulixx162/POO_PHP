<?php
declare(strict_types=1);
namespace ejercicio6;

/**
 * Ejercicio 06: Clase Libro
 * Conceptos clave:
 * - Métodos de consulta que formatean y devuelven información del objeto.
 * - Uso de $this para construir salidas descriptivas a partir de atributos.
 */
class Libro
{
    // Propiedades (estado del objeto)
    public string $titulo = '';
    public string $autor = '';
    public int $paginas = 0;
    public int $anioPublicacion = 0;

    // Métodos de consulta
    public function obtenerFichaTecnica(): string
    {
        return "Título: '{$this->titulo}' | Autor: {$this->autor} | Año: {$this->anioPublicacion} | Páginas: {$this->paginas}";
    }

    public function esLibroExtenso(): bool
    {
        return $this->paginas > 300;
    }
}

// Creación de instancias y asignación de valores
$libro1 = new Libro();
$libro1->titulo = 'Cien años de soledad';
$libro1->autor = 'Gabriel García Márquez';
$libro1->paginas = 471;
$libro1->anioPublicacion = 1967;

$libro2 = new Libro();
$libro2->titulo = 'El Principito';
$libro2->autor = 'Antoine de Saint-Exupéry';
$libro2->paginas = 96;
$libro2->anioPublicacion = 1943;

// Ejecución de pruebas y salida en pantalla
echo "<h3>Biblioteca - Fichas Técnicas</h3><br>\n";
echo $libro1->obtenerFichaTecnica() . " | ¿Extenso?: " . ($libro1->esLibroExtenso() ? 'Sí' : 'No') . "<br>\n";
echo $libro2->obtenerFichaTecnica() . " | ¿Extenso?: " . ($libro2->esLibroExtenso() ? 'Sí' : 'No') . "<br>\n";
