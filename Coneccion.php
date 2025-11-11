<?php


class coneccion
{
    private function __construct()
    {
    } // evitamos que haya objetos

    static function conectar()
    {
        $opciones = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');
        $link = new PDO(
            'mysql:host=192.168.1.84:3307;dbname=cards', // db de prueba con las tarjetas.
            'a2',
            'a2', // El server xamp no tiene pass.
            $opciones
        );
        $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
        return $link;
    }



//if (!$conn) {
//die("Error al Conectar a la base de datos: " . mysqli_connect_error());
//};

}

