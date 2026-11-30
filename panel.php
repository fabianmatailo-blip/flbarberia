<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Cliente | Barbería Elite</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-auth">
    <div class="form-container">
        <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 💈</h2>
        <p>Has iniciado sesión correctamente en el sistema de la barbería.</p>
        <br>
        <a href="index.php" class="btn-principal">Ir a la página principal</a>
        <br><br>
        <a href="logout.php" class="btn-salir">Cerrar Sesión</a>
    </div>
</body>
</html>