<?php
declare(strict_types=1);

/**
 * Representa un docente con su especialidad.
 */
class Docente extends PersonaAcademica
{
    public function __construct(
        string $codigo,
        string $nombre,
        string $correo,
        private readonly string $especialidad
    ) {
        parent::__construct($codigo, $nombre, $correo);
    }

    public function getEspecialidad(): string
    {
        return $this->especialidad;
    }
}
