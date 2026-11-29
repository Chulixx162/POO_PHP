<?php
declare(strict_types=1);

/**
 * Clase base abstracta para todos los tipos de empleados (Herencia y LSP).
 */
abstract class EmpleadoAbstracto
{
    public function __construct(
        protected readonly string $id,
        protected readonly string $nombre,
        protected readonly string $cargo,
        protected readonly Departamento $departamento
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getCargo(): string
    {
        return $this->cargo;
    }

    public function getDepartamento(): Departamento
    {
        return $this->departamento;
    }

    abstract public function calcularSalarioNeto(): float;

    abstract public function obtenerModalidad(): string;
}
