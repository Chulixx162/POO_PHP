<?php
declare(strict_types=1);

/**
 * Ejercicio 65: Sistema de dispositivos (Principio de Segregación de Interfaces - ISP)
 * Conceptos clave:
 * - Es mejor tener varias interfaces específicas y pequeñas que una interfaz general "gorda".
 * - ImpresoraBasica solo implementa Imprimible; no se ve obligada a implementar escanear o enviarFax.
 * - Multifuncional implementa las tres interfaces porque realmente soporta todas.
 */
// Interfaces segregadas y específicas por capacidad (ISP)
interface Imprimible
{
    public function imprimir(string $documento): string;
}

interface Escaneable
{
    public function escanear(string $documento): string;
}

interface EnviablePorFax
{
    public function enviarFax(string $documento, string $numeroDestino): string;
}

// Dispositivos que implementan únicamente las interfaces que soportan
class ImpresoraBasica implements Imprimible
{
    public function __construct(
        private readonly string $modelo
    ) {
    }

    public function imprimir(string $documento): string
    {
        return "[{$this->modelo}] Imprimiendo documento: {$documento}";
    }
}

class EscanerOficina implements Escaneable
{
    public function __construct(
        private readonly string $modelo
    ) {
    }

    public function escanear(string $documento): string
    {
        return "[{$this->modelo}] Escaneando a PDF: {$documento}";
    }
}

class Multifuncional implements Imprimible, Escaneable, EnviablePorFax
{
    public function __construct(
        private readonly string $modelo
    ) {
    }

    public function imprimir(string $documento): string
    {
        return "[{$this->modelo}] Imprimiendo a doble cara: {$documento}";
    }

    public function escanear(string $documento): string
    {
        return "[{$this->modelo}] Escaneando en alta resolución: {$documento}";
    }

    public function enviarFax(string $documento, string $numeroDestino): string
    {
        return "[{$this->modelo}] Enviando fax de '{$documento}' al número {$numeroDestino}";
    }
}

// --- Demostración ---
$impresora = new ImpresoraBasica('HP LaserJet 107');
$escaner = new EscanerOficina('Epson WorkForce');
$multi = new Multifuncional('Brother MFC-L2750');

echo "<h3>Ejercicio 65: Sistema de Dispositivos (ISP)</h3><br>\n";
echo $impresora->imprimir('Contrato_2026.pdf') . "<br>\n";
echo $escaner->escanear('Cedula_Ciudadania') . "<br>\n";
echo $multi->imprimir('Informe_Financiero.pdf') . "<br>\n";
echo $multi->escanear('Factura_001') . "<br>\n";
echo $multi->enviarFax('Orden_Compra_45', '+57 601 5550199') . "<br>\n";
