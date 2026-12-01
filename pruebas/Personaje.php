<?php 
  class Personaje{
    //atributos de personaje
   public string $nombre; 
   public string $ropa;
   public string $corte;
   public string $genero;

   public function caminar(): string{
    return "el {$this->nombre} de ropa {$this->ropa} de corte {$this->corte} de género {$this->genero} camina a 100KM/H ";

   }
   
   public function saltar(): string{
    return "el {$this->nombre} de ropa {$this->ropa} de corte {$this->corte} de género {$this->genero} salta 40 m de altura";


   }

   public function correr(): string{
    return "el {$this->nombre} de ropa {$this->ropa} de corte {$this->corte} de género {$this->genero} corre a 1000KM/H ";


   }

   public function dialogar(): string{
    return "el {$this->nombre} de ropa {$this->ropa} de corte {$this->corte} de género {$this->genero} dialoga sobre mujeres con petro ";

   }

   public function disparar(): string{
    return "el personaje {$this->nombre} dispara una ak47 en el sena";

   }

   public function conducir(): string{
    return "el {$this->nombre} de ropa {$this->ropa} de corte {$this->corte} de género {$this->genero} conduce un supra mk4";


   }

   



  


  }


  $lucia = new Personaje(); 
  $lucia->nombre= "Lucia";
  $lucia->ropa = "gucci";
  $lucia->corte = "mullet";
  $lucia->genero = "Mujer";

  $jason = new Personaje(); 
  $jason->nombre= "Jason";
  $jason->ropa = "supreme";
  $jason->corte = "taper fade";
  $jason->genero = "Hombre";




  echo $lucia->caminar() . "<br>";
  echo $lucia->saltar() . "<br>";
  echo $lucia->correr() . "<br>";
  echo $lucia->dialogar() . "<br>";
  echo $lucia->disparar() . "<br>";
  echo $lucia->conducir() . "<br> <hr>";

  echo $jason->caminar() . "<br>";
  echo $jason->saltar() . "<br>";
  echo $jason->correr() . "<br>";
  echo $jason->dialogar() . "<br>";
  echo $jason->disparar() . "<br>";
  echo $jason->conducir() . "<br>";

?>