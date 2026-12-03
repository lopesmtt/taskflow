<?php

session_start();

require_once __DIR__ . '/config.php';

// Garante a existência do token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Recebe e valida o ID pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("ID do cronograma inválido.");
}

// Busca o cronograma no banco de dados
$sql = "
    SELECT *
    FROM cronogramas
    WHERE id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$cronograma = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se o cronograma existe
if (!$cronograma) {
    exit("Cronograma não encontrado.");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar cronograma - TaskFlow</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <main>

        <section>

            <h1>Editar cronograma</h1>

            <form action="salvar_edicao_cronograma.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $cronograma['id'] ?>"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="titulo">Nome do cronograma:</label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="<?= htmlspecialchars($cronograma['titulo'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <label for="descricao">Descrição:</label>

                <textarea
                    id="descricao"
                    name="descricao"
                ><?= htmlspecialchars($cronograma['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                <button type="submit">
                    Salvar alterações
                </button>

            </form>

            <a href="../index.php#cronogramas">
                Voltar aos cronogramas
            </a>

        </section>

    </main>

</body>

</html>