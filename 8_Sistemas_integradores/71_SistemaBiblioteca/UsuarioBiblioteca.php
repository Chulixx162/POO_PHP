<?php
declare(strict_types=1);

/**
 * Representa un usuario lector de la biblioteca.
 */
class UsuarioBiblioteca
{
    public function __construct(
        private readonly string $id,
        private readonly string $nombre,
        private readonly int $limitePrestamos = 3
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getLimitePrestamos(): int
    {
        return $this->limitePrestamos;
    }
}
