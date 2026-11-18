<?php
    $estilo = "default";
    //Tiene cookie tema
    if(isset($_COOKIE['tema'])){
        $estilo = $_COOKIE['tema'];
    }
    //Entra por clear
    if(isset($_GET['clear']) && $_GET['clear']=='y'){
        $estilo = "default";
        //Borrar la cookie
        setcookie("tema", $estilo,1000);
    }
    //Entra por post (select)
    if(isset($_POST['estilo'])){
        $estilo = $_POST['estilo'];
        setcookie("tema", $estilo,time()+604800);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EJercicio 3.3.1</title>
</head>
<body>
    <form action="" method="post">
<select name="estilo">
    <option value="default" <?= $estilo=='default'?"selected":"" ?>>Default</option>
    <option value="default" <?= $estilo=='default'?"selected":"" ?>>Default</option>
    <option value="default" <?= $estilo=='default'?"selected":"" ?>>Default</option>
    <option value="default" <?= $estilo=='default'?"selected":"" ?>>Default</option>
</select>

    </form>
</body>
</html>