<?php
declare(strict_types=1);

/**
 * Contrato para agentes que atienden tickets de soporte.
 */
interface AtencionSoporteInterface
{
    public function atenderTicket(Ticket $ticket, string $diagnostico): void;
}
