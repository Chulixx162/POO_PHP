<?php
declare(strict_types=1);

/**
 * Representa un libro con composición de Autor y control de copias disponibles.
 */
class Libro
{
    private int $copiasDisponibles;

    public function __construct(
        private readonly string $isbn,
        private readonly string $titulo,
        private readonly Autor $autor,
        private readonly int $copiasTotales
    ) {
        if ($copiasTotales < 1) {
            throw new InvalidArgumentException('Debe haber al menos 1 copia del libro.');
        }
        $this->copiasDisponibles = $copiasTotales;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getAutor(): Autor
    {
        return $this->autor;
    }

    public function getCopiasDisponibles(): int
    {
        return $this->copiasDisponibles;
    }

    public function estaDisponible(): bool
    {
        return $this->copiasDisponibles > 0;
    }

    // Reglas de negocio / validaciones de disponibilidad y stock de copias
    public function prestarCopia(): void
    {
        if (!$this->estaDisponible()) {
            throw new RuntimeException("No hay copias disponibles de '{$this->titulo}'.");
        }
        $this->copiasDisponibles--;
    }

    public function devolverCopia(): void
    {
        if ($this->copiasDisponibles >= $this->copiasTotales) {
            throw new RuntimeException("Todas las copias de '{$this->titulo}' ya están en biblioteca.");
        }
        $this->copiasDisponibles++;
    }
}
