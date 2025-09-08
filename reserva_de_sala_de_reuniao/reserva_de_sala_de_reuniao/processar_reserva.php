<?php
include 'conexao.php';

// Receber os dados do formulário via POST
$nome = $_POST['nome'];
$data = $_POST['data'];
$horario = $_POST['horario'];

// Preparar a query para inserir no banco
$stmt = $conn->prepare("INSERT INTO reservas (nome, data_reuniao, horario) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $data, $horario);

// Executar inserção e checar resultado
if ($stmt->execute()) {
    $mensagem = "Reserva realizada com sucesso!";
} else {
    $mensagem = "Erro ao realizar a reserva: " . $stmt->error;
}

// Fechar conexão
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reserva Concluída</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $mensagem; ?></h1>

        <?php if ($mensagem === "Reserva realizada com sucesso!"): ?>
            <p>Detalhes da reserva:</p>
            <ul>
                <li>Nome: <strong><?php echo htmlspecialchars($nome); ?></strong></li>
                <li>Data: <strong><?php echo $data; ?></strong></li>
                <li>Horário: <strong><?php echo $horario; ?></strong></li>
            </ul>
        <?php endif; ?>

        <a href="reserva.php" class="btn-voltar">Fazer nova reserva</a>
        <a href="ver_reservas.php" class="btn-voltar">Ver todas as reservas</a>
    </div>
</body>
</html>
