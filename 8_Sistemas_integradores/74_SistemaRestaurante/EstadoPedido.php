<?php
declare(strict_types=1);

/**
 * Estados posibles de preparación de un pedido en el restaurante.
 */
enum EstadoPedido: string
{
    case PENDIENTE = 'Pendiente';
    case EN_PREPARACION = 'En preparación';
    case LISTO = 'Listo para servir';
    case ENTREGADO = 'Entregado';
}
