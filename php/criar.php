
<?php

// Inclui a conexão com o banco de dados
require_once __DIR__ . '/config.php';

// Verifica se os dados foram enviados pelo método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recebe os dados e remove espaços desnecessários
    $titulo = trim($_POST['titulo'] ?? '');
    $data = trim($_POST['data'] ?? '');

    // Verifica se os campos foram preenchidos
    if ($titulo === '' || $data === '') {

        exit("Erro: preencha todos os campos.");

    }

    // Comando SQL para inserir uma tarefa
    $sql = "INSERT INTO tarefas (titulo, data_previsao)
            VALUES (:titulo, :data_previsao)";

    // Prepara o comando SQL
    $stmt = $pdo->prepare($sql);

    // Envia os valores para o banco de dados
    $stmt->execute([
        ':titulo' => $titulo,
        ':data_previsao' => $data
    ]);

    // Exibe a confirmação
   // Redireciona para a página principal
header('Location: ../index.php');
exit;

} else {

    echo "Acesso não permitido.";

}
