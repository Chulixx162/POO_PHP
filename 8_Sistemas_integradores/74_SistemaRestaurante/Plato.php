<?php
declare(strict_types=1);

/**
 * Representa un plato del menú del restaurante.
 */
class Plato
{
    public function __construct(
        private readonly string $codigo,
        private readonly string $nombre,
        private readonly float $precio,
        private readonly string $categoria
    ) {
        if ($precio <= 0) {
            throw new InvalidArgumentException('El precio del plato debe ser mayor a cero.');
        }
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }
}
