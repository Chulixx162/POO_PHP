<?php
declare(strict_types=1);

/**
 * Tipos permitidos de movimiento financiero.
 */
enum TipoMovimiento: string
{
    case INGRESO = 'Ingreso';
    case GASTO = 'Gasto';
}
