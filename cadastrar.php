<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $editora = $_POST['editora'];
    $ano = $_POST['ano'];
    $status = $_POST['status_disponibilidade'];

    $sql = "INSERT INTO livros (titulo, autor, editora, ano, status_disponibilidade) 
            VALUES (:titulo, :autor, :editora, :ano, :status_disponibilidade)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':autor', $autor);
    $stmt->bindParam(':editora', $editora);
    $stmt->bindParam(':ano', $ano);
    $stmt->bindParam(':status_disponibilidade', $status);

    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Livros</title>

<link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="container">
        <h2>Cadastrar Livro</h2>
        <form method="POST">
            <input type="text" name="titulo" placeholder="Título" required>
            <input type="text" name="autor" placeholder="Autor" required>
            <input type="text" name="editora" placeholder="Editora" required>
            <input type="number" name="ano" placeholder="Ano" required>
            <select name="status_disponibilidade" required>
                <option value="Disponível">Disponível</option>
                <option value="Emprestado">Emprestado</option>
            </select>
            <div class="form-buttons">

<button type="submit" class="btn btn-add">
Salvar
</button>

<a href="index.php" class="btn btn-back">
Voltar
</a>

</div>
        </form>
    </div>
</body>
</html>