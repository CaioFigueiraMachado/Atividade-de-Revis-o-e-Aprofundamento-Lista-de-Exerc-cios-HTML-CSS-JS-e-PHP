<?php
$host = 'localhost';
$db   = 'feedback_produtos';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
} catch (PDOException $e) {
    die("Falha na conexão: " . $e->getMessage());
}

// Recebendo dados do formulário
$cliente = filter_input(INPUT_POST, 'cliente', FILTER_SANITIZE_STRING);
$nota = filter_input(INPUT_POST, 'nota', FILTER_VALIDATE_INT);
$comentario = filter_input(INPUT_POST, 'comentario', FILTER_SANITIZE_STRING);

if(!$cliente || !$nota || !$comentario) {
    die("Todos os campos são obrigatórios.");
}

// Inserindo no banco
$sql = "INSERT INTO feedback (cliente, nota, comentario) VALUES (:cliente, :nota, :comentario)";
$stmt = $pdo->prepare($sql);
$stmt->execute(['cliente'=>$cliente, 'nota'=>$nota, 'comentario'=>$comentario]);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Feedback Recebido</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="feedback">
    <h2>Obrigado pelo seu feedback!</h2>
    <p><strong>Produto:</strong> <?= htmlspecialchars($cliente) ?></p>
    <p><strong>Nota:</strong> <?= htmlspecialchars($nota) ?></p>
    <p><strong>Comentário:</strong> <?= htmlspecialchars($comentario) ?></p>
    <p><a href="feedback.php">Voltar à aba de feedback</a></p>
</div>
</body>
</html>
