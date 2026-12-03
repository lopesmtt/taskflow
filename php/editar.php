
<?php

// Inclui a conexão com o banco
require_once __DIR__ . '/config.php';

// Recebe o ID pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Verifica se o ID é válido
if (!$id || $id <= 0) {
    exit("ID da tarefa inválido.");
}

// Busca a tarefa no banco
$sql = "SELECT * FROM tarefas WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se a tarefa existe
if (!$tarefa) {
    exit("Tarefa não encontrada.");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar tarefa - TaskFlow</title>
</head>

<body>

    <h1>Editar tarefa</h1>

    <form action="salvar_edicao.php" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= (int) $tarefa['id'] ?>"
        >

        <label for="titulo">Nome da tarefa:</label>

        <input
            type="text"
            id="titulo"
            name="titulo"
            value="<?= htmlspecialchars($tarefa['titulo'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label for="data">Data de previsão:</label>

        <input
            type="date"
            id="data"
            name="data"
            value="<?= htmlspecialchars($tarefa['data_previsao'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <button type="submit">Salvar alterações</button>

    </form>

</body>
</html>
