<?php
declare(strict_types=1);

/**
 * Gestiona habitaciones y reservas del hotel.
 */
class Hotel
{
    // Entidades y estado de habitaciones y reservas
    /** @var array<int, Habitacion> */
    private array $habitaciones = [];

    /** @var array<string, ReservaHotel> */
    private array $reservas = [];

    private int $consecutivo = 1;

    public function __construct(
        private readonly string $nombre
    ) {
    }

    public function agregarHabitacion(Habitacion $habitacion): void
    {
        $this->habitaciones[$habitacion->getNumero()] = $habitacion;
    }

    // Reglas de negocio / validaciones de existencia de habitación
    public function crearReserva(Huesped $huesped, int $numeroHabitacion, int $noches): ReservaHotel
    {
        $habitacion = $this->habitaciones[$numeroHabitacion]
            ?? throw new InvalidArgumentException("Habitación {$numeroHabitacion} no existe.");

        $codigo = 'RES-' . str_pad((string) $this->consecutivo++, 3, '0', STR_PAD_LEFT);
        $reserva = new ReservaHotel($codigo, $huesped, $habitacion, $noches);
        $this->reservas[$codigo] = $reserva;

        return $reserva;
    }

    /** @return Habitacion[] */
    public function obtenerDisponibles(): array
    {
        return array_values(array_filter(
            $this->habitaciones,
            static fn(Habitacion $h): bool => $h->estaDisponible()
        ));
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
