<?php
class Casino{

    //Atributos
    public string $cliente;
    public string $juego;
    private float $saldo;
    private string $cuentaBancaria;
    private int $documento;
    

    //Métodos Getter y Setter
    public function setSaldo(float $saldo): void{
        $this->saldo=$saldo;
    }

    public function getSaldo(): float{
       return $this->saldo;
    }

    public function setcuentaBancaria(string $numero): void{
        $this->cuentaBancaria=$numero;
    }

    public function getcuentaBancaria(): string{
        return $this->cuentaBancaria;
    }

    public function setDocumento(int $documento): void{
        $this->documento=$documento;
    }
 
    public function getDocumento(): int{
        return $this->documento;
    }

}

$objeto1 = new Casino();
$objeto1->cliente = "Pabón";
$objeto1->setSaldo(1000000.00);
$objeto1->juego = "Chiken";
$objeto1->setcuentaBancaria('207-12345678');
$objeto1->setDocumento(1234567890);

echo $objeto1->cliente . "<br>";
echo $objeto1->getSaldo() . "<br>";
echo $objeto1->juego . "<br>";
echo $objeto1->getcuentaBancaria() . "<br>";
echo $objeto1->getDocumento() . "<br>";



?>