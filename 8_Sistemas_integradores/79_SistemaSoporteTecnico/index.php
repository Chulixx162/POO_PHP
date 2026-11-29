<?php
declare(strict_types=1);

/**
 * Ejercicio 79: Sistema de Soporte Técnico
 */
// Carga de dependencias
require_once __DIR__ . '/EstadoTicket.php';
require_once __DIR__ . '/TicketException.php';
require_once __DIR__ . '/AtencionSoporteInterface.php';
require_once __DIR__ . '/UsuarioSoporte.php';
require_once __DIR__ . '/Tecnico.php';
require_once __DIR__ . '/Ticket.php';
require_once __DIR__ . '/MesaAyuda.php';

// Flujo principal de demostración: apertura, validación de reglas y cierre
$mesa = new MesaAyuda();
$usuario = new UsuarioSoporte('USR-09', 'Ricardo León', 'Contabilidad');
$tecnico = new Tecnico('TEC-02', 'Natalia Ortiz', 'Redes y VPN');

echo "<h3>Ejercicio 79: Sistema de Soporte Técnico</h3><br>\n";

$ticket1 = $mesa->abrirTicket($usuario, 'Falla de conexión VPN', 'Alta');
$ticket2 = $mesa->abrirTicket($usuario, 'Actualización de licencia Office', 'Baja');

try {
    // Intento inválido: cerrar sin resolver
    $ticket2->cerrar();
} catch (TicketException $e) {
    echo "Regla de negocio validada: {$e->getMessage()}<br>\n";
}

$tecnico->atenderTicket($ticket1, 'Se renovó certificado y se reinició el túnel VPN.');
$ticket1->cerrar();

echo "<br>Estado de tickets:<br>\n";
foreach ($mesa->listarTickets() as $ticket) {
    echo $ticket->obtenerResumen() . "<br>\n";
}
