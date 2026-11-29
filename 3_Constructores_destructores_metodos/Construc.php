<?php
    class Construc{
        //Declarar propiedades o Atributos
        
        public string $color;
        public string $marca;
        public string $modelo;
        public string $placa;

        public function __construct(string $color, string $marca, string $modelo, string $placa )
        {
            $this->color = $color;
            $this->marca = $marca;
            $this->modelo = $modelo;
            $this->placa = $placa;

        }

        public function presentar(): void
        {
            echo "Este es un {$this->marca}, modelo {$this->modelo}, con un color {$this->color}, y la placa es: {$this->placa}<br>";
        }
    }

    $carro1 = new Construc("Rojo", "Toyota", "2010", "ABC123");
    $carro1->presentar();



?>