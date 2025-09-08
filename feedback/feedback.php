<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Feedback de Produtos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Formulário de Feedback</h2>
<form action="processar_feedback.php" method="POST">
    <label for="cliente">Nome do Produto <span class="required">*</span></label>
    <input type="text" id="cliente" name="cliente" required>

    <label for="nota">Nota (1 a 5) <span class="required">*</span></label>
    <select id="nota" name="nota" required>
        <option value="">Selecione...</option>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>

    <label for="comentario">Comentário <span class="required">*</span></label>
    <textarea id="comentario" name="comentario" rows="4" required></textarea>

    <input type="submit" value="Enviar Feedback">
</form>
</body>
</html>
