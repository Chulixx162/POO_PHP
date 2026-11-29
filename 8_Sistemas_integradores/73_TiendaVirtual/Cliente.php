<?php
declare(strict_types=1);

/**
 * Representa un cliente de la tienda.
 */
class Cliente
{
    public function __construct(
        private readonly string $id,
        private readonly string $nombre,
        private readonly string $correo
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

    public function getCorreo(): string
    {
        return $this->correo;
    }
}
