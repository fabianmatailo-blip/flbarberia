<?php
$servidor   = getenv("MYSQLHOST")     ?: "localhost";
$usuario_db = getenv("MYSQLUSER")     ?: "root";
$clave_db   = getenv("MYSQLPASSWORD") ?: "";
$base_datos = getenv("MYSQLDATABASE") ?: "barberia_db";
$puerto     = getenv("MYSQLPORT")     ?: 3306;

$conn = new mysqli($servidor, $usuario_db, $clave_db, $base_datos, $puerto);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
