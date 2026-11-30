<?php
$servidor = "localhost";
$usuario_db = "root";
$clave_db = "";
$base_datos = "barberia_db";

$conn = new mysqli($servidor, $usuario_db, $clave_db, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión con la base de datos: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>