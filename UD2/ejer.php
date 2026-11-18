<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saludo</title>
</head>
<body>
    <?php
    if(isset($nombre)){
        echo "<h1>Hola $nombre>/h1>";
    }else:
    ?>
<form action="" method="post">
    <label for= "nombre">Nombre</label>
    <label type= "text" name="name"></br>
    <button type= "submit">Enviar</button>
</form>

</body>
</html>