<?php
    ini_set('display_errors','1');
    ini_set('display_startup_errors','1');
    ini_set('error_reporting','1');

    $link = new PDO('mysql:host=localhost;dbname=agencia',"root","Diegos31003100");
    // hay dos tipo de objetos 1) objetos PDO (objeto de coneccion) y 2) objetos PDO statement (maneja datos)
    //[statemente = orden]
    // $link = new PDO('Mysql: host=localhost; dbname=agencia', "root", "Diegos31003100");

    // 1) Conectarnos.
    // PDO= PDO significa PHP Data Objects, Objetos de Datos de PHP, una extensión para acceder a bases de datos.
    // Tutorial de PDO

    // dsn: Aqui decimos que estamos usando la DB mysql.
    // host=localhost; la direcion del servidor. (apache 80 local)
    // dbname = nombre de la db
    // usu=
    // pass= sino hay no poner nada ''
    // $link es una variable, es un objeto del tipo PDO.
    // Esto deberia de estar en una clase coneccion, y el codigo link debe de ser un metodo de la clase.
    // Esto gestiona la capa coneccion.

    // 2)
    $sql= "select regID, regNombre from regiones";
    // Preparacion
    $stmt= $link->prepare($sql);
    // Esto gestiona la capa de datos. (mantiene la seguridad)

    $stmt->execute(); // ejecuta la consulta y lo almacena en el objeto.

    $regiones= $stmt-> fetchAll(); // (fetch = 'traer a')

    ?>


<html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Listas regiones desde la DB</title>
</head>
<body>
    <h3> Listado de las regiones </h3>

    <!-- print_r($regiones); -->
    <?php
        foreach ( $regiones as $region ){
            echo $region['regID'];
            echo $region['regNombre'];
            echo '<br/>';
        }

    ?>


</body>
</html>