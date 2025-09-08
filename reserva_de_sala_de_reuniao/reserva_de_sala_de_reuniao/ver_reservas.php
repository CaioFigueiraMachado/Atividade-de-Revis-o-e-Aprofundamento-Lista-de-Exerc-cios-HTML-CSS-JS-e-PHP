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
    <title>Lista de Reservas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Reservas de Sala de Reunião</h1>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome do Solicitante</th>
                        <th>Data</th>
                        <th>Horário</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><?php echo $row['data_reuniao']; ?></td>
                            <td><?php echo $row['horario']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhuma reserva encontrada.</p>
        <?php endif; ?>

        <a href="reserva.php" class="btn-voltar">Fazer nova reserva</a>
    </div>
</body>
</html>

<?php
$conn->close();
?>
