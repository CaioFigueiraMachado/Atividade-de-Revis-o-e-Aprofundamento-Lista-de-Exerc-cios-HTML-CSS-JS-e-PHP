<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $telefone = htmlspecialchars($_POST['telefone']);

    // Insere os dados no banco
    $sql = "INSERT INTO clientes (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";
    
    if ($conn->query($sql) === TRUE) {
        $mensagem = "Cliente cadastrado com sucesso!";
        $sucesso = true;
    } else {
        $mensagem = "Erro ao cadastrar cliente: " . $conn->error;
        $sucesso = false;
    }
} else {
    header("Location: form.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cliente</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // Exibe o alert se o cadastro foi realizado
        window.onload = function() {
            <?php if ($sucesso) { ?>
                alert("<?php echo $mensagem; ?>");
            <?php } ?>
        };
    </script>
</head>
<body>
    <div class="container">
        <h2><?php echo $mensagem; ?></h2>
        <ul>
            <li><strong>Nome:</strong> <?php echo $nome; ?></li>
            <li><strong>E-mail:</strong> <?php echo $email; ?></li>
            <li><strong>Telefone:</strong> <?php echo $telefone; ?></li>
        </ul>
        <a href="form.php"><button>Voltar ao Formulário</button></a>
    </div>
</body>
</html>
