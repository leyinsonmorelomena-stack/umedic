<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "umedic_dp";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    error_log("Error de conexión: " . $conn->connect_error, 3, __DIR__ . 'Logs/errores.log');
    die("Error al conectar con la base de datos");
}
?>
