<?php
declare(strict_types=1);

/**
 * Orquesta el catálogo, usuarios y préstamos de la biblioteca.
 */
class Biblioteca
{
    // Entidades y estado interno de la biblioteca
    /** @var array<string, Libro> */
    private array $catalogo = [];

    /** @var array<string, UsuarioBiblioteca> */
    private array $usuarios = [];

    /** @var array<string, Prestamo> */
    private array $prestamos = [];

    private int $consecutivo = 1;

    public function registrarLibro(Libro $libro): void
    {
        $this->catalogo[$libro->getIsbn()] = $libro;
    }

    public function registrarUsuario(UsuarioBiblioteca $usuario): void
    {
        $this->usuarios[$usuario->getId()] = $usuario;
    }

    // Reglas de negocio / validaciones de préstamo y límite por usuario
    public function prestarLibro(string $isbn, string $usuarioId, string $fecha): Prestamo
    {
        $libro = $this->catalogo[$isbn] ?? throw new InvalidArgumentException("Libro no encontrado: {$isbn}");
        $usuario = $this->usuarios[$usuarioId] ?? throw new InvalidArgumentException("Usuario no encontrado: {$usuarioId}");

        $activos = $this->contarPrestamosActivos($usuarioId);
        if ($activos >= $usuario->getLimitePrestamos()) {
            throw new RuntimeException("{$usuario->getNombre()} alcanzó el límite de préstamos.");
        }

        $libro->prestarCopia();
        $codigo = 'PR-' . str_pad((string) $this->consecutivo++, 3, '0', STR_PAD_LEFT);
        $prestamo = new Prestamo($codigo, $libro, $usuario, $fecha);
        $this->prestamos[$codigo] = $prestamo;

        return $prestamo;
    }

    public function devolverLibro(string $codigoPrestamo, string $fechaDevolucion): void
    {
        $prestamo = $this->prestamos[$codigoPrestamo]
            ?? throw new InvalidArgumentException("Préstamo no encontrado: {$codigoPrestamo}");

        $prestamo->marcarDevuelto($fechaDevolucion);
        $prestamo->getLibro()->devolverCopia();
    }

    private function contarPrestamosActivos(string $usuarioId): int
    {
        $total = 0;
        foreach ($this->prestamos as $prestamo) {
            if (!$prestamo->estaDevuelto() && $prestamo->getUsuario()->getId() === $usuarioId) {
                $total++;
            }
        }

        return $total;
    }

    /** @return Prestamo[] */
    public function listarPrestamos(): array
    {
        return array_values($this->prestamos);
    }
}
