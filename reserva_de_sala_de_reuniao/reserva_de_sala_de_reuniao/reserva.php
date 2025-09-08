<?php
include 'conexao.php';

// Buscar todas as reservas no banco de dados
$sql = "SELECT * FROM reservas ORDER BY nome, data_reuniao, horario";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Sala de Reunião</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="icon-calendar"></div>

        <h1>Reserva de Sala de Reunião</h1>

        <form action="processar_reserva.php" method="POST" class="reserva-form">
            <label for="nome">Nome do Solicitante:</label>
            <input type="text" id="nome" name="nome" required placeholder="Seu nome">

            <label for="data">Data da Reunião:</label>
            <input type="date" id="data" name="data" required>

            <label for="horario">Horário da Reunião:</label>
            <input type="time" id="horario" name="horario" required>

            <button type="submit">Reservar Sala</button>
        </form>

        <div class="illustration"></div>
    </div>
</body>
</html>
