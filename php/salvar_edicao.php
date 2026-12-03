<?php
// Inclui a conexão com o banco de dados

require_once __DIR__ .'/config.php';

//Verifica se os dados foram enviados por POST
if($_SERVER['REQUEST_METHOD'] ==='POST'){

//Recebe os dados do formulário

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$titulo = trim($_POST['titulo'] ?? '');
$data = trim($_POST['data'] ?? '');

//Verifica se os dados são válidos
if (!$id || $id <= 0 || $titulo === '' || $data === '') {
    exit("Erro: dados inválidos.");

}
// Atualiza a tarefa no banco de dados
$sql = "UPDATE tarefas
        SET titulo = :titulo,
        data_previsao = :data_previsao
        WHERE id = :id";

    //Prepara o comando SQL
    $stmt = $pdo->prepare($sql);

    //Execute a atualização
    $stmt->execute([
        ':titulo' => $titulo,
        ':data_previsao' => $data,
        ':id' => $id
    ]);

    //Retorna para a página principal
    header('Location: ../index.php');
    exit;

} else {

    echo "Acesso não permitido";
}