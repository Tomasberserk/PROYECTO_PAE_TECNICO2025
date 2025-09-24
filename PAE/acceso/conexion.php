<?php
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "pae";

$conn = new mysqli($host, $usuario, $password, $bd);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
