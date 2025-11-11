<?php

echo "arreglos asociativos, que sus indices son texto <br/>";
$cliente ['nombre']= 'Ana';
$cliente ['dni']= '21072385';
$cliente ['correo']= 'corre@domino.com';
echo $cliente['dni'] . '<br/><hr/>';

echo ' <br/> arreglos asociativos de forma array, mostrando propiedades y valores <br/>';
$clientes=array('nombre'=>'Juan', 'dni'=>21072385555, 'correo'=>'correo@dominio.com');
// echo "correo= " . $clientes['dni'] . '<br/>';
// Aqui el indice se refiere al indice que use, en clases es la propiedad.
// el objeto seria cliente y nombre, dni y correo serian las propiedades
// con indice obtengo el nombre de la propiedad y con valor el valor de la propeidad.
//
foreach($clientes as $indice=>$valor){
    echo 'indice= ' . $indice . ' -- ' . $valor . '<br/>';
}

echo ' <br/> <hr/> arreglos asociativos de forma array, mostrando solo valores <br/>';
foreach($clientes as $cliente){
    echo 'cliente= ' . $cliente . '<br/>';
}

echo "<br/><hr/> Calcular el minimo valor";
$infla= array(10,5,20,3,8,15,10,3,2,18,7,9);
$min= $infla[0];
$max= $infla[0];
$avg= $infla[0];
for($i=0; $i<12; $i++){
    if ($infla[$i] < $min){
        $min= $infla[$i];
    }
    if ($infla[$i] > $max){
        $max= $infla[$i];
    }
    $avg= $infla[$i] + $avg;
}
echo ' <br/> valor Minimo= ' . $min . '<br/>';
echo ' <br/> valor Maximo= ' . $max . '<br/>';
echo ' <br/> valor Total= ' . $avg . '<br/>';
echo ' <br/> valor Promedio= ' . $avg/12 . '<br/> <hr/>';

echo ' (print_r) muestra indices y valores: <br/>';
print_r($infla);

echo(' <hr/> (print_r) Muestra las propiedades (indice) y los valores: <br/>');
print_r($clientes);

echo(' <hr/> (var_dump) Muestra el total, las propuedades y el tipo y los valores:<br/>');
var_dump($clientes);

echo(' <hr/> (array_push) Agrega un valor hasta el final (solo un parametro):<br/>');
array_push($infla, 987) ;
echo '<br/>' . var_dump($infla);

echo(' <hr/> (array_pop) Elimina la ultima fila :<br/>');
array_pop($infla) ;
echo '<br/>' . var_dump($infla);

echo(' <hr/> (array_pop) Elimina la ultima fila :<br/>');
array_pop($infla) ;
echo '<br/>' . var_dump($infla);

echo(' <hr/> (array_shift) Elimina al  principio (solo un parametro) :<br/>');
array_shift($infla) ;
echo '<br/>' . var_dump($infla);

echo(' <hr/> (array_unshift) Agrega al principio (solo un parametro) :<br/>');
array_unshift($infla, 3333) ;
echo '<br/>' . var_dump($infla) . '<br/>';

echo 'busca dentro de un arreglo: <br/>';
$meses=array ('diciembre','agosto', 'enero');
sort($meses);
if (in_array('enero', $meses)){
    echo "SI esta en el arreglo";
} else {
    echo "NO  esta en el arreglo";
}

echo '<hr/> Rango entre numero o letras <br/>';
//$num= range(a,s);
//foreach ($num as $valor){
    // echo $valor . '<br/>';
//}


echo "Crear una tabla HTML con alumnos y notas<br/>";
//$alumnos = array ('Juan', 'Martin', 'Nicolas', 'Carlos');
//$notas = array (2, 6, 9, 10);

$alumnos ['nombre']= 'Ana';
$alumnos ['notas']= '21072385';


echo '<hr> objeto anidado: <br/>';
$alumnosX = array ('Ana1'=>'17', 'Diego'=>'27','Jose'=>'7', 'Atrid'=>'2');
//var_dump($alumnosX);
echo ' Array de 4 filas, cada fila tiene el nombre y la nota. (par - clave) <br/> <hr/>';
print_r($alumnosX);  echo '<br/>';

//print_r($notas);  echo '<br/>';
echo ' Tabla de alumnos con sus notas: <br/>';
?>
 <html>
    <head></head>

     <body>
        <table border="1" cellspacing="5" cellpadding="5" >
            <th> Alumnos</th>
            <th> Notas</th>

                <?php // Imprime la fila con todas las columnas.
                    $min= 10000;
                    $max= 0;
                    $avg= 0;
                    foreach ($alumnosX as $prop=>$valor) {
                        // Cada inteaccion pinta una fila (TR)
                 ?>
                <tr>
                    <td>
                        <?php echo $prop; ?>
                    </td>
                    <td>
                        <?php echo $valor; ?>
                    </td>
                </tr>
                <?php
                    if ($valor < $min){
                        $min= $valor;
                    }
                    if ($valor > $max){
                        $max= $valor;
                    }
                    $avg= $valor + $avg;
                ?>
                <?php } ?>
                <tr>
                    <td colspan="2" >Nota Minima: <?php echo $min;  ?> </td>
                </tr>
                <tr>
                    <td colspan="2" >Nota Maximo: <?php echo $max;  ?> </td>
                </tr>
                <tr>
                    <td colspan="2" >Promedio: <?php  echo $avg/2;?> </td>
                </tr>
        </table>
     </body>
 </html>


<!--
Con include: si encontrolal gun error mostrara algun warning y seguira ejecuando.
Con require, cuando encuentre algun error se parara.
Con require_once: Incluye una vez
*** include podria ser para cosas que nos son vitales, faltan imagenes, o encabazedos o algo asi.
*** pero las funciones sino pudoi cargarla no deberia de cargar nada y pararse.
-->


<?php

    // Si super un monto le damos descuento.
    function verDescuento($valor){
        if ($valor > 50 && $valor <= 100){
            $valor_N = $valor * 0.1 - $valor;
            // var_dump($valor_N);
            echo " valor = " . $valor_N;  // " .  descuento del 10%= " . $valor - ($valor * .10);
            echo '<hr/>';
        } elseif ( $valor > 100 && $valor <= 200 ){
            $valor_N = $valor - ($valor * 0.2);
            echo "descuento del 20%= " . $valor_N;
        }

    }
    verDescuento(120);
?>
