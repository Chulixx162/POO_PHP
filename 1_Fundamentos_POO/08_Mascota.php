<?php
declare(strict_types=1);

/**
 * Ejercicio 08: Clase Mascota
 * Conceptos clave:
 * - Métodos de comportamiento que simulan acciones y alteran el estado del objeto.
 * - Control básico de límites en la energía de la mascota.
 */
class Mascota
{
    // Propiedades (estado del objeto)
    public string $nombre = '';
    public string $especie = '';
    public int $edad = 0;
    public int $energia = 100;

    // Métodos de comportamiento
    public function comer(): string
    {
        $this->energia = min(100, $this->energia + 25);
        return "{$this->nombre} ({$this->especie}) ha comido. Energía actual: {$this->energia}%.";
    }

    public function jugar(): string
    {
        if ($this->energia < 20) {
            return "{$this->nombre} está muy cansado/a para jugar. Necesita dormir o comer (Energía: {$this->energia}%).";
        }

        $this->energia -= 20;
        return "{$this->nombre} jugó felizmente. Energía restante: {$this->energia}%.";
    }

    public function dormir(): string
    {
        $this->energia = 100;
        return "{$this->nombre} durmió y recuperó toda su energía ({$this->energia}%).";
    }
}

// Creación de instancia y asignación de valores
$mascota = new Mascota();
$mascota->nombre = 'Max';
$mascota->especie = 'Perro';
$mascota->edad = 3;
$mascota->energia = 50;

// Ejecución de pruebas y salida en pantalla
echo "<h3>Comportamiento de Mascota</h3><br>\n";
echo $mascota->jugar() . "<br>\n";
echo $mascota->jugar() . "<br>\n";
echo $mascota->jugar() . "<br>\n"; // Debería indicar que está cansado (< 20)
echo $mascota->comer() . "<br>\n";
echo $mascota->dormir() . "<br>\n";
