<?php
declare(strict_types=1);

/**
 * Representa un estudiante matriculado en un programa.
 */
class Estudiante extends PersonaAcademica
{
    public function __construct(
        string $codigo,
        string $nombre,
        string $correo,
        private readonly string $programa
    ) {
        parent::__construct($codigo, $nombre, $correo);
    }

    public function getPrograma(): string
    {
        return $this->programa;
    }
}
