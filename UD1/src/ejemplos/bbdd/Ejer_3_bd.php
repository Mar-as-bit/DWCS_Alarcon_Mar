<?php

function getUserByNic(string $nic):array|false{
    $usuario=false;
    $sql ="SELECT id, "

    $usuario= $statement ->fetch()


}


function addUser(
    string $nic,
    string $email,
    string $contrasena,
    string $nombre,
    string $apellido1,
    string $apellido2 = null
):bool{
    $agregado = false;
    $sql = "INSERT INTO usuarios( nic, email, nombre, apellido1, apelldio3, contrasena) VALUES ('')"

    try{
        $db = getConnection();
        $agregado = $db->exec($sql) === 1;
    } catch (PDOException $th) {
        error_log("Error al intentar usuario $sql :" . $th-intl_get_error_message())
    }
}

if (count ($error))

?>