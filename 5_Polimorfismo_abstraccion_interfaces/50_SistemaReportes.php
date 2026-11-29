<?php

declare(strict_types=1);

/**
 * Ejercicio 50: Sistema de reportes
 * Patrón: Abstracción e interfaces combinadas.
 * La interfaz Exportable define la capacidad de exportar, mientras la clase abstracta
 * ReporteBase centraliza el título y los datos comunes para PDF, CSV y HTML.
 */

// Contrato (interfaz) común
interface Exportable
{
    public function exportar(): string;
}

// Clase base abstracta
abstract class ReporteBase implements Exportable
{
    /**
     * @param string[] $filas
     */
    public function __construct(
        protected string $titulo,
        protected array $filas
    ) {
    }

    public function obtenerTitulo(): string
    {
        return $this->titulo;
    }

    abstract public function exportar(): string;
}

// Implementación concreta
class ReportePDF extends ReporteBase
{
    public function exportar(): string
    {
        $cantidad = count($this->filas);
        return "[PDF] Documento '{$this->titulo}' renderizado con {$cantidad} registros.";
    }
}

// Implementación concreta
class ReporteCSV extends ReporteBase
{
    public function exportar(): string
    {
        $contenido = implode(';', $this->filas);
        return "[CSV] {$this->titulo}: {$contenido}";
    }
}

// Implementación concreta
class ReporteHTML extends ReporteBase
{
    public function exportar(): string
    {
        $items = implode(', ', $this->filas);
        return "[HTML] &lt;h1&gt;{$this->titulo}&lt;/h1&gt; &lt;p&gt;{$items}&lt;/p&gt;";
    }
}

// Pruebas e instanciación
$datos = ['Ventas Enero: $1200', 'Ventas Febrero: $1450', 'Ventas Marzo: $1800'];

/** @var Exportable[] $reportes */
$reportes = [
    new ReportePDF('Resumen Trimestral', $datos),
    new ReporteCSV('Resumen Trimestral', $datos),
    new ReporteHTML('Resumen Trimestral', $datos),
];

foreach ($reportes as $reporte) {
    echo $reporte->exportar() . "<br>\n";
}
