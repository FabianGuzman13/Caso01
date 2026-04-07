<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd =  "ventas_db";

$conn = new mysqli($servidor, $usuario, $password, $bd);

if ($conn->connect_error) {
    die("Error de conexiòn: " . $conn->connect_error);
}
?>