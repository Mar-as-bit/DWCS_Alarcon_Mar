<?php
session_start();

const LIMITE_SEGUNDOS = 300; // 5 minutos

$nombre = '';
$pedirNombre = true;

// Si el usuario envía el formulario, guardamos su nombre y la hora actual
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {
    $nombre = trim($_POST['nombre']);

    if ($nombre !== '') {
        $_SESSION['nombre'] = $nombre;
        $_SESSION['ultimo_acceso'] = time();
        $pedirNombre = false;
    }
}

// Si ya hay un nombre guardado y no han pasado más de 5 minutos, lo saludamos
if (isset($_SESSION['nombre'], $_SESSION['ultimo_acceso'])) {
    $tiempoTranscurrido = time() - (int) $_SESSION['ultimo_acceso'];

    if ($tiempoTranscurrido <= LIMITE_SEGUNDOS) {
        $nombre = $_SESSION['nombre'];
        $pedirNombre = false;

        // Actualizamos la hora para que el límite de 5 minutos sea desde el último acceso
        $_SESSION['ultimo_acceso'] = time();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Saludo personalizado</title>
</head>
<body>

<?php if ($pedirNombre): ?>
    <h1>Introduce tu nombre</h1>

    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <button type="submit">Enviar</button>
    </form>

<?php else: ?>
    <h1>¡Hola, <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>!</h1>
    <p>Bienvenido de nuevo.</p>

    <form method="post">
        <button type="submit" name="nombre" value="">Cambiar de usuario</button>
    </form>
<?php endif; ?>

</body>
</html>