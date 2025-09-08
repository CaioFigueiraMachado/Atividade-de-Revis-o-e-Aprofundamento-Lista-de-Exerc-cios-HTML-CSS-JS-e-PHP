<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "reserva_de_sala_de_reuniao";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
