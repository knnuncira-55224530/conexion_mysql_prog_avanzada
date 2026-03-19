<?php
$dbhost = "localhost"; // servidor
$dbuser = "root";      // usuario
$dbpass = "";          // contraseña
$dbname = "usuarios_db"; // base de datos

$conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>