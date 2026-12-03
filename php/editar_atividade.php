
<?php

session_start();

// Inclui a conexão com o banco
require_once __DIR__ . '/config.php';

// Garante a existência do token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Recebe e valida o ID pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("ID da atividade inválido.");
}

// Busca a atividade no banco
$sql = "
    SELECT *
    FROM atividades_cronograma
    WHERE id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$atividade = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se a atividade existe
if (!$atividade) {
    exit("Atividade não encontrada.");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar atividade - TaskFlow</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <main>

        <section>

            <h1>Editar atividade</h1>

            <form action="salvar_edicao_atividade.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $atividade['id'] ?>"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="titulo">Nome da atividade:</label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="<?= htmlspecialchars($atividade['titulo'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <label for="status">Status:</label>

                <select id="status" name="status" required>

                    <option value="pendente"
                        <?= $atividade['status'] === 'pendente' ? 'selected' : '' ?>>
                        Pendente
                    </option>

                    <option value="em_andamento"
                        <?= $atividade['status'] === 'em_andamento' ? 'selected' : '' ?>>
                        Em andamento
                    </option>

                    <option value="concluida"
                        <?= $atividade['status'] === 'concluida' ? 'selected' : '' ?>>
                        Concluída
                    </option>

                </select>

                <label for="data_prevista">Data prevista:</label>

                <input
                    type="date"
                    id="data_prevista"
                    name="data_prevista"
                    value="<?= htmlspecialchars($atividade['data_prevista'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <label for="observacao">Observação:</label>

                <textarea
                    id="observacao"
                    name="observacao"
                ><?= htmlspecialchars($atividade['observacao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                <button type="submit">Salvar alterações</button>
<label for="prioridade">Prioridade:</label>

<select name="prioridade" id="prioridade" required>
    <option value="alta" <?= $atividade['prioridade'] === 'alta' ? 'selected' : '' ?>>
        Alta
    </option>

    <option value="media" <?= $atividade['prioridade'] === 'media' ? 'selected' : '' ?>>
        Média
    </option>

    <option value="baixa" <?= $atividade['prioridade'] === 'baixa' ? 'selected' : '' ?>>
        Baixa
    </option>
</select>
            </form>

        </section>

    </main>

</body>
</html>
