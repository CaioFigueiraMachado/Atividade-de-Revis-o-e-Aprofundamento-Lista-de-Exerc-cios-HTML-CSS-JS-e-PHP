<?php
// Configurações do banco
$host = "localhost";
$usuario = "root"; // coloque seu usuário do MySQL
$senha = "";       // coloque sua senha do MySQL
$banco = "cadastrar1_cliente";

// Conexão com MySQL
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
