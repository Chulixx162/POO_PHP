<?php

declare(strict_types=1);

namespace Hospital;

use Override;

class Persona
{
    public function __construct(
        protected string $nombre,
        protected int $documento,
        protected int $edad
    ) {}
    public function saludar(): string
    {
        return "Hola, soy {$this->nombre} y tengo {$this->edad} años";
    }
}
class Doctor extends Persona
{
    public function __construct(
        string $nombre,
        int $documento,
        int $edad,
        private string $especializacion
    ) {
        return parent::__construct($nombre, $documento, $edad);
    }
    public function presentar(): string
    {
        return "Hola, soy el doctor {$this->nombre}, identificado con el documento {$this->documento}, tengo {$this->edad} años y estoy especializado en {$this->especializacion}.";
    }
}
class Paciente extends Persona
{
    public function __construct(
        string $nombre,
        int $documento,
        int $edad,
        private string $cita
    ) {
        return parent::__construct($nombre, $documento, $edad);
    }
    public function loco(): string
    {
        return "Hola soy {$this->nombre}, identificado con {$this->documento} y tengo cita {$this->cita}";
    }
}
class Enfermero extends Persona
{
    public function __construct(
        string $nombre,
        int $documento,
        int $edad,
        private string $turno
    ) {
        return parent::__construct($nombre, $documento, $edad);
    }
    public function loca(): string
    {
        return "Hola soy {$this->nombre}, identificado con {$this->documento} y tengo el turno en la {$this->turno}";
    }
}

$Persona1 = new Persona("Juanma", 1076907690, 17);
$Persona2 = new Doctor("Jaime", 1076907699, 18, "Arrebato");
$Persona3 = new Paciente("Julio", 1076907696, 19, "akfaf");
$Persona4 = new Enfermero("Juanmaaa", 1076907590, 20, "akjfkaf");

echo $Persona1-> saludar();
echo $Persona2-> presentar();
echo $Persona3-> loco();
echo $Persona4-> loca();
?>