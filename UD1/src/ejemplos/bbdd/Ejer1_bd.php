<?php

function getConexion()
{
    //1º Tenemos que establecer la conexión entre PHP y la BD.
    $dsn = "mysql:host=db;dbname=Ejer1_bd";
    try {
        $conexion = new PDO($dsn, "root", "root");
    } catch (PDOException $e) {
        echo "Error en la conexion con la BD.";
        die();
    }

    return $conexion;
}

function addUsuario(string $nombre, string $apellido1, string $apellido2, string $email, string $nic, string $contra)
{


    $sql = "INSERT INTO usuarios( nombre, apellido1, apellido2, email, nic, contra) VALUES ('$nombre','$apellido1','$apellido2','$email','$nic','$contra')";
    $conexion = getConexion();
    echo "Consulta ejecutada: <br><span>$sql</span><br>";
    try {
        $filasAfectadas = $conexion->exec($sql);
        echo "Se ha agregado $filasAfectadas cliente(s)<br>";
    } catch (PDOException $th) {
        echo "Algo ha fallado en la consulta.<br>";
    }

    $conexion = null;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    addUsuario($_POST['nombre'], $_POST['apellido1'], $_POST['apellido2'], $_POST['email'], $_POST['nic'], $_POST['contra']);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar usuario</title>
</head>

<body>
    <form action="" method="post">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre"><br>
        <label for="apellido1">Apellido1</label>
        <input type="text" name="apellido1"><br>
        <label for="apellido2">Apellido2</label>
        <input type="text" name="apellido2"><br>
        <label for="email">email</label>
        <input type="text" name="email"><br>
        <label for="nic">Nic Usuario</label>
        <input type="text" name="nic"><br>
        <label for="contra">Contraseña</label>
        <input type="text" name="contra"><br>

        <button type="submit">Agregar</button>
    </form>


</body>


