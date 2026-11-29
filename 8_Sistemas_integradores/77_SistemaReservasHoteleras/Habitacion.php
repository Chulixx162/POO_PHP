<?php
declare(strict_types=1);

/**
 * Representa una habitación del hotel con control de estado y tarifa.
 */
class Habitacion
{
    private EstadoHabitacion $estado = EstadoHabitacion::DISPONIBLE;

    public function __construct(
        private readonly int $numero,
        private readonly string $tipo,
        private readonly float $tarifaNoche
    ) {
        if ($tarifaNoche <= 0) {
            throw new InvalidArgumentException('La tarifa por noche debe ser positiva.');
        }
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function getTarifaNoche(): float
    {
        return $this->tarifaNoche;
    }

    public function getEstado(): EstadoHabitacion
    {
        return $this->estado;
    }

    public function estaDisponible(): bool
    {
        return $this->estado === EstadoHabitacion::DISPONIBLE;
    }

    public function ocupar(): void
    {
        if (!$this->estaDisponible()) {
            throw new RuntimeException("La habitación {$this->numero} no está disponible.");
        }
        $this->estado = EstadoHabitacion::OCUPADA;
    }

    public function liberar(): void
    {
        $this->estado = EstadoHabitacion::DISPONIBLE;
    }
}
