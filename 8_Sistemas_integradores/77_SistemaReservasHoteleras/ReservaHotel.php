<?php
declare(strict_types=1);

/**
 * Representa una reserva hotelera con cálculo de estadía y cancelación.
 */
class ReservaHotel
{
    private bool $activa = true;

    public function __construct(
        private readonly string $codigo,
        private readonly Huesped $huesped,
        private readonly Habitacion $habitacion,
        private readonly int $noches
    ) {
        // Reglas de negocio / validaciones de estadía mínima y ocupación
        if ($noches <= 0) {
            throw new InvalidArgumentException('El número de noches debe ser al menos 1.');
        }
        $this->habitacion->ocupar();
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function calcularTotal(): float
    {
        return $this->habitacion->getTarifaNoche() * $this->noches;
    }

    public function cancelar(): void
    {
        // Reglas de negocio / validaciones de cancelación y liberación
        if (!$this->activa) {
            throw new RuntimeException("La reserva {$this->codigo} ya estaba cancelada.");
        }
        $this->activa = false;
        $this->habitacion->liberar();
    }

    public function obtenerResumen(): string
    {
        $estado = $this->activa ? 'Activa' : 'Cancelada';
        return sprintf(
            "[%s] Huésped: %s | Hab. %d (%s) | %d noches | Total: \$%s | %s",
            $this->codigo,
            $this->huesped->getNombre(),
            $this->habitacion->getNumero(),
            $this->habitacion->getTipo(),
            $this->noches,
            number_format($this->calcularTotal(), 2, '.', ','),
            $estado
        );
    }
}
