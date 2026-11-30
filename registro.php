<?php
session_start();
include 'conexion.php';

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string(trim($_POST['nombre']));
    $correo = $conn->real_escape_string(trim($_POST['correo']));
    $telefono = $conn->real_escape_string(trim($_POST['telefono']));
    $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);

    $verificar = $conn->query("SELECT id FROM usuarios WHERE correo = '$correo'");
    if ($verificar->num_rows > 0) {
        $error = "Este correo ya está registrado.";
    } else {
        $sql = "INSERT INTO usuarios (nombre, correo, telefono, clave) VALUES ('$nombre', '$correo', '$telefono', '$clave')";
        if ($conn->query($sql) === TRUE) {
            $mensaje = "¡Cuenta creada con éxito! Ya puedes iniciar sesión.";
        } else {
            $error = "Error al registrar: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Barbería Elite</title>
    <link rel="stylesheet" href="estilos.css?v=12">
</head>
<body class="bg-auth">
    <div class="form-container">
<div class="logo">FL<span>barberia</span></div>        <h2>Crear Cuenta</h2>

        <?php if($mensaje != "") echo "<p class='alerta'>$mensaje</p>"; ?>
        <?php if($error != "") echo "<p class='alerta-error'>$error</p>"; ?>

        <form method="POST" action="">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="text" name="telefono" placeholder="Teléfono / WhatsApp" required>
            <input type="password" name="clave" placeholder="Crea una contraseña" required>
            <button type="submit">Registrarme</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
    </div>

    <script src="script.js?v=12"></script>
</body>
</html>