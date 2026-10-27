<?php

function getConexion()
{
    //1º Tenemos que establecer la conexión entre PHP y la BD.
    $conexion = new mysqli("db", "usuarioBD", "abc123", "base_ejer1", 3306);
    if ($conexion->connect_error) {
        echo "Error de conexión";
        die();
    }
    return $conexion;
}