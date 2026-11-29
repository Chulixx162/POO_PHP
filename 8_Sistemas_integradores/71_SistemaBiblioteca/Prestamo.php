<?php
declare(strict_types=1);

/**
 * Representa un préstamo individual de un libro a un usuario.
 */
class Prestamo
{
    // Entidades y estado del préstamo
    private bool $devuelto = false;
    private ?string $fechaDevolucion = null;

    public function __construct(
        private readonly string $codigo,
        private readonly Libro $libro,
        private readonly UsuarioBiblioteca $usuario,
        private readonly string $fechaPrestamo
    ) {
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getLibro(): Libro
    {
        return $this->libro;
    }

    public function getUsuario(): UsuarioBiblioteca
    {
        return $this->usuario;
    }

    public function estaDevuelto(): bool
    {
        return $this->devuelto;
    }

    public function marcarDevuelto(string $fechaDevolucion): void
    {
        if ($this->devuelto) {
            throw new RuntimeException("El préstamo {$this->codigo} ya fue devuelto.");
        }
        $this->devuelto = true;
        $this->fechaDevolucion = $fechaDevolucion;
    }

    public function obtenerResumen(): string
    {
        $estado = $this->devuelto ? "Devuelto ({$this->fechaDevolucion})" : 'Activo';
        return "[{$this->codigo}] {$this->libro->getTitulo()} -> {$this->usuario->getNombre()} | {$estado}";
    }
}
