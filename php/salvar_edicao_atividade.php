
<?php

session_start();

require_once __DIR__ . '/config.php';

// Verifica se o formulário foi enviado por POST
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
    exit("ID da atividade inválido.");
}

// Recebe os campos
$titulo = trim($_POST['titulo'] ?? '');
$status = $_POST['status'] ?? '';
$data = $_POST['data_prevista'] ?? '';
$observacao = trim($_POST['observacao'] ?? '');

$prioridade = $_POST['prioridade'] ?? '';

$prioridadesValidas = ['alta', 'media', 'baixa'];

if (!in_array($prioridade, $prioridadesValidas, true)) {
    exit("Erro: prioridade inválida.");
}
// Valida os campos obrigatórios
if ($titulo === '' || $data === '') {
    exit("Erro: preencha os campos obrigatórios.");
}

// Valida o status
$statusPermitidos = [
    'pendente',
    'em_andamento',
    'concluida'
];

if (!in_array($status, $statusPermitidos, true)) {
    exit("Erro: status inválido.");
}

// Valida o formato da data
$dataObjeto = DateTime::createFromFormat('!Y-m-d', $data);

if (!$dataObjeto || $dataObjeto->format('Y-m-d') !== $data) {
    exit("Erro: data inválida.");
}

// Atualiza a atividade
// Atualiza a atividade
$sql = "
    UPDATE atividades_cronograma
    SET
        titulo = :titulo,
        status = :status,
        data_prevista = :data_prevista,
        observacao = :observacao,
        prioridade = :prioridade
    WHERE id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':titulo' => $titulo,
    ':status' => $status,
    ':data_prevista' => $data,
    ':observacao' => $observacao,
    ':prioridade' => $prioridade,
    ':id' => $id
]);

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':titulo' => $titulo,
    ':status' => $status,
    ':data_prevista' => $data,
    ':observacao' => $observacao,
    ':prioridade' => $prioridade,
    ':id' => $id
]);

// Retorna ao TaskFlow
header('Location: ../index.php#cronogramas');
exit;

