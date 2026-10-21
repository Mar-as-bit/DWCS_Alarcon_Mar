<?php

//En conexion está todo lo relacionado con MySQL (aqui es donde se crea $pdo)
//Y con esto lo conectamos con eso
require "conexion.php";

//Con esto leemos y validamos los datos una vez enviado
//Por eso es  =="POST" es decir, cuando el usuario le haya dado al botón de registrarse
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //El trim sirve para quitar los espacios en blanco del principio y final 
    //guardamos en la variable lo que le hemos escrito
    $nombre = trim($_POST["nombre"]);
    $apellido1 = trim($_POST["apellido1"]);
    $apellido2 = trim($_POST["apellido2"]);
    $nic = trim($_POST["nic"]);
    $email = trim($_POST["email"]);
    //No hay trim porque el espacio puede ser parte de la contraseña
    $password = $_POST["password"];

    //El strlen sirve para contar los caracteres
    if ($nombre == "" || strlen($nombre) > 60) 

    //Las comprobaciones si la variable está vacia o si se pasa de caracteres
    if ($apellido1 == "" || strlen($apellido1) > 100) 

    if (strlen($apellido2) > 100) 

    if ($nic == "" || strlen($nic) > 30) 

    if ($email == "" || strlen($email) > 320 || !filter_var($email, FILTER_VALIDATE_EMAIL)) 

    if ($password == "") 


    // Busca en usuarios en la tabla 
    // DONDE el nic o el email coincidan
    //Los ? son espacios para los datos
    $sql = "SELECT * FROM usuarios WHERE nic = ? OR email = ?";
    //El prepare() es para preparar la consulta
    $consulta = $pdo->prepare($sql);
    // El execute sustituye el primer ? por $nic y el segundo por $email
    $consulta->execute([$nic, $email]);

// El fetch() coge una fila del resultado
// Si coinciden los datos con unos registrados
//Pero si no encuentra nada ya no entra en el if y devuelve un false
    if ($consulta->fetch()) {
        $errores[] = "El NIC o el correo ya están registrados.";
    }

    // Si no hay errores, guardar usuario
    if (empty($errores)) {
        //convierte la contraseña en un hash seguro
        $hash = password_hash($password, PASSWORD_DEFAULT);

        //Insertar en la base de datos 
        $sql = "INSERT INTO usuarios (nombre, apellido1, apellido2, nic, email, password_hash)
                VALUES (?, ?, ?, ?, ?, ?)";

        //prepare() para preparar la base de datos
        $consulta = $pdo->prepare($sql);
        $consulta->execute([$nombre, $apellido1, $apellido2, $nic, $email, $hash]);

       
        exit;
    }
}

?>

<h1>Registro</h1>

<a href="login.php">Iniciar sesión</a>

<?php foreach ($errores as $error): ?>
    <p style="color:red"><?= $error ?></p>
<?php endforeach; ?>

<form method="post">
    <input type="text" name="nombre" placeholder="Nombre" maxlength="60" required><br>
    <input type="text" name="apellido1" placeholder="Primer apellido" maxlength="100" required><br>
    <input type="text" name="apellido2" placeholder="Segundo apellido" maxlength="100"><br>
    <input type="text" name="nic" placeholder="NIC" maxlength="30" required><br>
    <input type="email" name="email" placeholder="Correo" maxlength="320" required><br>
    <input type="password" name="password" placeholder="Contraseña" required><br>
    <button>Registrarse</button>
</form>


