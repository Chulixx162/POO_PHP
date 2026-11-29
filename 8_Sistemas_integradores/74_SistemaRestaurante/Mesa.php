<?php
declare(strict_types=1);

/**
 * Representa una mesa física del restaurante y su disponibilidad.
 */
class Mesa
{
    private bool $ocupada = false;

    public function __construct(
        private readonly int $numero,
        private readonly int $capacidad
    ) {
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getCapacidad(): int
    {
        return $this->capacidad;
    }

    public function estaOcupada(): bool
    {
        return $this->ocupada;
    }

    public function ocupar(): void
    {
        // Reglas de negocio / validaciones de disponibilidad de mesa
        if ($this->ocupada) {
            throw new RuntimeException("La mesa {$this->numero} ya está ocupada.");
        }
        $this->ocupada = true;
    }

    public function liberar(): void
    {
        $this->ocupada = false;
    }
}
