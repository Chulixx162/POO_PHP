<?php
declare(strict_types=1);

/**
 * Coordina la creación y seguimiento de tickets.
 */
class MesaAyuda
{
    // Entidades y estado de tickets registrados
    /** @var array<string, Ticket> */
    private array $tickets = [];
    private int $consecutivo = 1;

    public function abrirTicket(UsuarioSoporte $usuario, string $asunto, string $prioridad = 'Media'): Ticket
    {
        $codigo = 'TKT-' . str_pad((string) $this->consecutivo++, 3, '0', STR_PAD_LEFT);
        $ticket = new Ticket($codigo, $usuario, $asunto, $prioridad);
        $this->tickets[$codigo] = $ticket;

        return $ticket;
    }

    /** @return Ticket[] */
    public function listarTickets(): array
    {
        return array_values($this->tickets);
    }
}
