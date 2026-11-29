<?php
declare(strict_types=1);

/**
 * Clase base para personas dentro del sistema académico.
 */
abstract class PersonaAcademica
{
    public function __construct(
        protected readonly string $codigo,
        protected readonly string $nombre,
        protected readonly string $correo
    ) {
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getCorreo(): string
    {
        return $this->correo;
    }
}
