<?php

declare(strict_types=1);

/**
 * Ejercicio 53: Empresa y departamentos
 * Relación: Agregación.
 * Departamento puede existir de forma independiente fuera de Empresa y luego
 * agregarse a ella (relación "tiene un" con ciclo de vida independiente).
 */

// Clase componente independiente (agregación)
class Departamento
{
    public function __construct(
        private string $nombre,
        private int $cantidadEmpleados
    ) {
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerCantidadEmpleados(): int
    {
        return $this->cantidadEmpleados;
    }
}

// Clase contenedora (agregación con Departamento)
class Empresa
{
    /** @var Departamento[] */
    private array $departamentos = [];

    public function __construct(
        private string $razonSocial
    ) {
    }

    public function agregarDepartamento(Departamento $departamento): void
    {
        $this->departamentos[] = $departamento;
    }

    public function calcularTotalEmpleados(): int
    {
        $total = 0;
        foreach ($this->departamentos as $depto) {
            $total += $depto->obtenerCantidadEmpleados();
        }
        return $total;
    }

    public function mostrarEstructura(): void
    {
        echo "Empresa: {$this->razonSocial}<br>\n";
        foreach ($this->departamentos as $depto) {
            echo "- Departamento {$depto->obtenerNombre()}: {$depto->obtenerCantidadEmpleados()} empleados<br>\n";
        }
        echo "Total de empleados: {$this->calcularTotalEmpleados()}<br>\n";
    }
}

// Pruebas e instanciación
$deptoTI = new Departamento('Tecnología', 18);
$deptoRH = new Departamento('Recursos Humanos', 6);
$deptoVentas = new Departamento('Ventas', 12);

$empresa = new Empresa('InnovaTech S.A.S.');
$empresa->agregarDepartamento($deptoTI);
$empresa->agregarDepartamento($deptoRH);
$empresa->agregarDepartamento($deptoVentas);

$empresa->mostrarEstructura();
