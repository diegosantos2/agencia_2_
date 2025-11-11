<?php
ini_set('display_errors','1');
ini_set('display_startup_errors','1');
ini_set('error_reporting','1');

    #### configuración general de sistema  ####
    session_start(); /*  para la sesion. */

    function activo($seccion)
    {
        $archivo_actual = basename($_SERVER['PHP_SELF'], '.php');
        return ($seccion==$archivo_actual)?'active':'';
    }
