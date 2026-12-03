
<?php

session_start();

require_once __DIR__ . '/config.php';

// Verifica se a requisição foi enviada por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Acesso não permitido.");
}

// Valida o token CSRF
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    exit("Erro: token de segurança inválido.");
}

// Recebe e valida o ID da atividade
$id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$id || $id <= 0) {
    exit("ID da atividade inválido.");
}

// Exclui somente a atividade selecionada
$sql = "
    DELETE FROM atividades_cronograma
    WHERE id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

// Retorna ao módulo de cronogramas
header('Location: ../index.php#cronogramas');
exit;
