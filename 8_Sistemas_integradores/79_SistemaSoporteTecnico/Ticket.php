<?php
declare(strict_types=1);

/**
 * Representa un ticket de soporte técnico con transiciones validadas.
 */
class Ticket
{
    // Entidades y estado del ticket
    private EstadoTicket $estado = EstadoTicket::ABIERTO;
    private ?Tecnico $tecnicoAsignado = null;
    private ?string $solucion = null;

    public function __construct(
        private readonly string $codigo,
        private readonly UsuarioSoporte $solicitante,
        private readonly string $asunto,
        private readonly string $prioridad
    ) {
        if (trim($asunto) === '') {
            throw new TicketException('El asunto del ticket no puede estar vacío.');
        }
    }

    // Reglas de negocio / validaciones de ciclo de vida del ticket
    public function asignarTecnico(Tecnico $tecnico): void
    {
        if ($this->estado === EstadoTicket::CERRADO) {
            throw new TicketException("No se puede asignar técnico al ticket cerrado {$this->codigo}.");
        }
        $this->tecnicoAsignado = $tecnico;
        $this->estado = EstadoTicket::EN_ATENCION;
    }

    public function resolver(string $solucion): void
    {
        if ($this->tecnicoAsignado === null) {
            throw new TicketException('Debe asignarse un técnico antes de resolver el ticket.');
        }
        if (trim($solucion) === '') {
            throw new TicketException('La descripción de la solución es obligatoria.');
        }
        $this->solucion = $solucion;
        $this->estado = EstadoTicket::RESUELTO;
    }

    public function cerrar(): void
    {
        if ($this->estado !== EstadoTicket::RESUELTO) {
            throw new TicketException('Solo se puede cerrar un ticket que haya sido resuelto.');
        }
        $this->estado = EstadoTicket::CERRADO;
    }

    public function obtenerResumen(): string
    {
        $tecnico = $this->tecnicoAsignado?->getNombre() ?? 'Sin asignar';
        $solucionTexto = $this->solucion ?? 'Pendiente';

        return "[{$this->codigo}] ({$this->prioridad}) {$this->asunto} | Solicitante: {$this->solicitante->getNombre()} | Técnico: {$tecnico} | Estado: {$this->estado->value} | Solución: {$solucionTexto}";
    }
}
