<?php
class Receta{
    public string $nombre;
    public int $porciones;
    public int $tiempo;

    public function describirReceta(): string{
        return "la receta {$this->nombre} es para {$this->porciones} personas y se demora {$this->tiempo} minutos\n";
    }
 
}

$receta1 = new Receta();
$receta1-> nombre ="arroz con pollo";
$receta1-> porciones =3;
$receta1-> tiempo = 60;

echo $receta1-> describirReceta();


?>