<?php
ini_set('display_errors','1');
ini_set('display_startup_errors','1');
ini_set('error_reporting','1');

class foo
{
    public function publico()
    {
        echo 'metodo publico <br>'; // no es bueno poner un echo dentro de un metodo.
    }
    private function privado()
    {
        echo 'metodo privado <br>'; // no es bueno poner un echo dentro de un metodo.
    }
    static function estatico($asd)
    {
        echo 'metodo estatico ' .  $asd . ' <br>'; // no es bueno poner un echo dentro de un metodo.
    }
}

// # esto debe de ir en otro archivo.
echo'llamamos a los metodos <br/>';
$Foo = new foo();
$Foo->publico();
// $Foo->privado(); // no se puede ejecuitar
$Foo->estatico('sss'); //

Foo::estatico('aaa');


// acceso a los 3 metoso
// y hacer la llama pa estatisc pero con Foo no con $
// y con los :: haciendo referencia sin necestridad de tipo coneccion.
