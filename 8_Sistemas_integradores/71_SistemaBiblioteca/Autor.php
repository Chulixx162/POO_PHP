<?php
declare(strict_types=1);

/**
 * Representa un autor de libros.
 */
class Autor
{
    public function __construct(
        private readonly string $nombre,
        private readonly string $nacionalidad
    ) {
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getNacionalidad(): string
    {
        return $this->nacionalidad;
    }
}
