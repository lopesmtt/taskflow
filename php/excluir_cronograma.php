
<?php

session_start();

require_once __DIR__ . '/config.php';

// Verifica se a solicitação foi enviada por POST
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

// Recebe e valida o ID
$id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$id || $id <= 0) {
    exit("ID do cronograma inválido.");
}

// Verifica se o cronograma existe
$sqlVerificar = "
    SELECT id
    FROM cronogramas
    WHERE id = :id
";

$stmtVerificar = $pdo->prepare($sqlVerificar);

$stmtVerificar->execute([
    ':id' => $id
]);

if (!$stmtVerificar->fetch()) {
    exit("Cronograma não encontrado.");
}

// Exclui o cronograma
$sql = "
    DELETE FROM cronogramas
    WHERE id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

// Retorna ao TaskFlow
header('Location: ../index.php#cronogramas');
exit;
