<?php


    declare(strict_types=1);


    class Partido{

        public function __construct(
            public string $nombreEqui1,
            public string $nombreEqui2,
            public int $gol1,
            public int $gol2,
            public string $ubicacion,
            private float $ganancia,

            
        ){

        }

        public function marcadorFinal(): string {
            return "El equipo {$this->nombreEqui1},Marco {$this->gol1},  V.S El equipo {$this->nombreEqui2},Marco {$this->gol2}, Se disputo en {$this->ubicacion}";
        }

        public function getGanancia(): string {
            return "Se recaudo en el partido un total de $ {$this->ganancia}";
        }

        
        



    }

    $partido1 = new Partido(
            "Real Madrid",
            "Barcelona",
            7,
            1,
            "Bernabeu",
            157.000
        );

    echo $partido1->marcadorFinal() . "<br>";
    echo $partido1->getGanancia();


?>