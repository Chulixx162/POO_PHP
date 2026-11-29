<?php
declare(strict_types=1);

/**
 * Técnico encargado de diagnosticar y resolver tickets.
 */
class Tecnico implements AtencionSoporteInterface
{
    public function __construct(
        private readonly string $id,
        private readonly string $nombre,
        private readonly string $especialidad
    ) {
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEspecialidad(): string
    {
        return $this->especialidad;
    }

    public function atenderTicket(Ticket $ticket, string $diagnostico): void
    {
        $ticket->asignarTecnico($this);
        $ticket->resolver($diagnostico);
    }
}
