<?php
//programa para imprimir mensaje de Bienvenida
//Creado por veronica villa uarez
//fecha:09/09/25
//appweb1.php
class texto
{
    public $texto1="Bienvenidos a programacion de App Web";
    public function imprimirtexto()
    {
        echo $this->texto1."<br>";
        print $this->texto1;
    }
}
$obj1=new texto ;
$obj1-> imprimirtexto();
?>