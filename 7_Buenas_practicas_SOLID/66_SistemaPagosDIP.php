<?php
declare(strict_types=1);

/**
 * Ejercicio 66: Sistema de pagos (Principio de Inversión de Dependencias - DIP)
 * Conceptos clave:
 * - Los módulos de alto nivel (ProcesadorCompra) no dependen de módulos de bajo nivel
 *   (Stripe, PayPal), sino ambos de abstracciones (PasarelaPagoInterface).
 * - Inyección de dependencias mediante el constructor.
 */
// Abstracción / Interfaz para invertir dependencias (DIP)
interface PasarelaPagoInterface
{
    public function procesarPago(float $monto, string $referencia): string;
}

// Implementaciones de bajo nivel que dependen de la abstracción
class PasarelaStripe implements PasarelaPagoInterface
{
    public function procesarPago(float $monto, string $referencia): string
    {
        $valor = number_format($monto, 2, '.', ',');
        return "Pago aprobado vía Stripe por \${$valor} (Ref: {$referencia})";
    }
}

class PasarelaPayPal implements PasarelaPagoInterface
{
    public function procesarPago(float $monto, string $referencia): string
    {
        $valor = number_format($monto, 2, '.', ',');
        return "Pago aprobado vía PayPal por \${$valor} (Ref: {$referencia})";
    }
}

// Módulo de alto nivel con inyección de dependencias por constructor
class ProcesadorCompra
{
    public function __construct(
        private readonly PasarelaPagoInterface $pasarela
    ) {
    }

    public function finalizarCompra(string $cliente, float $total, string $referencia): string
    {
        if ($total <= 0) {
            throw new InvalidArgumentException('El monto de la compra debe ser mayor a cero.');
        }

        $resultado = $this->pasarela->procesarPago($total, $referencia);
        return "Cliente: {$cliente} -> {$resultado}";
    }
}

// --- Demostración ---
echo "<h3>Ejercicio 66: Sistema de Pagos (DIP)</h3><br>\n";

$compraStripe = new ProcesadorCompra(new PasarelaStripe());
echo $compraStripe->finalizarCompra('Mariana Díaz', 250000, 'ORD-1001') . "<br>\n";

$compraPayPal = new ProcesadorCompra(new PasarelaPayPal());
echo $compraPayPal->finalizarCompra('Julián Vega', 180500, 'ORD-1002') . "<br>\n";
