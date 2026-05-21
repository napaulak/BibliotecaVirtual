<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM livros WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    echo "Livro não encontrado.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $editora = $_POST['editora'];
    $ano = $_POST['ano'];
    $status = $_POST['status_disponibilidade'];

    $sql = "UPDATE livros 
            SET titulo = :titulo, autor = :autor, editora = :editora, ano = :ano, status_disponibilidade = :status_disponibilidade 
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':autor', $autor);
    $stmt->bindParam(':editora', $editora);
    $stmt->bindParam(':ano', $ano);
    $stmt->bindParam(':status_disponibilidade', $status);
    $stmt->bindParam(':id', $id);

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
        <h2>Editar Livro</h2>
        <form method="POST">
            <input type="text" name="titulo" value="<?= htmlspecialchars($livro['titulo']) ?>" required>
            <input type="text" name="autor" value="<?= htmlspecialchars($livro['autor']) ?>" required>
            <input type="text" name="editora" value="<?= htmlspecialchars($livro['editora']) ?>" required>
            <input type="number" name="ano" value="<?= $livro['ano'] ?>" required>
            <select name="status_disponibilidade" required>
                <option value="Disponível" <?= $livro['status_disponibilidade'] == 'Disponível' ? 'selected' : '' ?>>Disponível</option>
                <option value="Emprestado" <?= $livro['status_disponibilidade'] == 'Emprestado' ? 'selected' : '' ?>>Emprestado</option>
            </select>
            <div class="form-buttons">

<button type="submit" class="btn btn-edit">
Atualizar
</button>

<a href="index.php" class="btn btn-back">
Voltar
</a>

</div>
        </form>
    </div>
</body>
</html>