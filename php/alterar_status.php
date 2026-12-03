
<?php

// Inicia a sessão
session_start();

// Inclui a conexão com o banco de dados
require_once __DIR__ . '/config.php';

// Verifica se a requisição utiliza o método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Acesso não permitido.");
}

// Recebe o token CSRF enviado pelo formulário
$token = $_POST['csrf_token'] ?? '';

// Verifica se o token é válido
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    exit("Erro: solicitação inválida.");
}

// Recebe e valida o ID da tarefa
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("Erro: ID inválido.");
}

// Busca o status atual da tarefa no banco de dados
$sql = "SELECT status FROM tarefas WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se a tarefa existe
if (!$tarefa) {
    exit("Tarefa não encontrada.");
}

// Alterna o status da tarefa
if ($tarefa['status'] === 'pendente') {
    $novoStatus = 'concluida';
} else {
    $novoStatus = 'pendente';
}

// Atualiza o status no banco de dados
$sql = "UPDATE tarefas SET status = :status WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':status' => $novoStatus,
    ':id' => $id
]);
// Retorna para a página principal
header('Location: ../index.php');
exit;

// Redireciona para a página inicial
header('Location: ../index.php');
exit;
