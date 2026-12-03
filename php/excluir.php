<?php

session_start();

//Inclui a conexão com o banco de dados
require_once __DIR__ . '/config.php';

//verifica se os dados foram enviados por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

//recebe o token enviado pelo formulário
$token = $_POST['csrf_token'] ?? '';

//verifica se o token é válido
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    exit("Erro: solicitação inválida.");
}
//recebe o ID da tarefa
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

//verifica se o ID é válido
if (!$id || $id <= 0) {
    exit("Erro: ID inválido");

}
//comando SQL para excluir tarefa

$sql = "DELETE FROM tarefas WHERE id = :id";
//prepara o comando SQL 
$stmt = $pdo->prepare($sql);

//executa a exclusão

$stmt->execute([
    ':id' => $id
]);
// retorna para a lógica principal
header('Location: ../index.php');
exit;

} else {
    echo "Acesso não permitido.";
}