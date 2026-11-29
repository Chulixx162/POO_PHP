<?php

declare(strict_types=1);

/**
 * Ejercicio 51: Biblioteca y libros
 * Relación: Composición.
 * La Biblioteca crea y gestiona internamente el ciclo de vida de sus objetos Libro;
 * los libros no se instancian fuera ni sobreviven independientemente de la biblioteca.
 */

// Clase componente (composición)
class Libro
{
    public function __construct(
        private string $titulo,
        private string $autor,
        private string $isbn,
        private bool $disponible = true
    ) {
    }

    public function obtenerTitulo(): string
    {
        return $this->titulo;
    }

    public function estaDisponible(): bool
    {
        return $this->disponible;
    }

    public function prestar(): bool
    {
        if (!$this->disponible) {
            return false;
        }
        $this->disponible = false;
        return true;
    }

    public function describir(): string
    {
        $estado = $this->disponible ? 'Disponible' : 'Prestado';
        return "{$this->titulo} — {$this->autor} (ISBN: {$this->isbn}) [{$estado}]";
    }
}

// Clase contenedora (composición con Libro)
class Biblioteca
{
    /** @var Libro[] */
    private array $libros = [];

    public function __construct(
        private string $nombre
    ) {
    }

    /**
     * Crea internamente la instancia de Libro (composición).
     */
    public function registrarLibro(string $titulo, string $autor, string $isbn): void
    {
        $this->libros[] = new Libro($titulo, $autor, $isbn);
    }

    public function prestarLibro(string $titulo): string
    {
        foreach ($this->libros as $libro) {
            if ($libro->obtenerTitulo() === $titulo) {
                return $libro->prestar()
                    ? "Libro '{$titulo}' prestado con éxito."
                    : "El libro '{$titulo}' ya está prestado.";
            }
        }
        return "El libro '{$titulo}' no existe en {$this->nombre}.";
    }

    public function listarCatalogo(): void
    {
        echo "Catálogo de {$this->nombre}:<br>\n";
        foreach ($this->libros as $libro) {
            echo "- {$libro->describir()}<br>\n";
        }
    }
}

// Pruebas e instanciación
$biblioteca = new Biblioteca('Biblioteca Central');
$biblioteca->registrarLibro('Clean Code', 'Robert C. Martin', '978-0132350884');
$biblioteca->registrarLibro('Design Patterns', 'Gang of Four', '978-0201633610');

echo $biblioteca->prestarLibro('Clean Code') . "<br>\n";
echo $biblioteca->prestarLibro('Clean Code') . "<br>\n";
$biblioteca->listarCatalogo();
