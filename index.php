<?php
require_once 'config.php';

$sql = "SELECT * FROM livros ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Livros</title>

<link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="container">
        <h1>📚 Gerenciamento de Livros</h1>
        <a href="cadastrar.php" class="btn btn-add">+ Cadastrar Livro</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Editora</th>
                    <th>Ano</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($livros) > 0): ?>
                    <?php foreach ($livros as $livro): ?>
                        <tr>
                            <td><?= $livro['id'] ?></td>
                            <td><?= htmlspecialchars($livro['titulo']) ?></td>
                            <td><?= htmlspecialchars($livro['autor']) ?></td>
                            <td><?= htmlspecialchars($livro['editora']) ?></td>
                            <td><?= $livro['ano'] ?></td>
                            <td><?= htmlspecialchars($livro['status_disponibilidade']) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $livro['id'] ?>" class="btn btn-edit">Editar</a>
                                <a href="excluir.php?id=<?= $livro['id'] ?>" class="btn btn-delete" onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Nenhum livro cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>