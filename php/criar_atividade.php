
<?php

// Inicia a sessão
session_start();

// Inclui a conexão com o banco de dados
require_once __DIR__ . '/config.php';

// Verifica se os dados foram enviados pelo método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Valida o token CSRF
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        exit("Erro: token de segurança inválido.");
    }

    // Recebe os dados do formulário
    $cronogramaId = filter_var(
        $_POST['cronograma_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $titulo = trim($_POST['titulo'] ?? '');
    $data = trim($_POST['data_prevista'] ?? '');
    $observacao = trim($_POST['observacao'] ?? '');
    $prioridade = $_POST['prioridade'] ?? 'media';

$prioridadesValidas = ['alta', 'media', 'baixa'];

if (!in_array($prioridade, $prioridadesValidas, true)) {
    exit("Erro: prioridade inválida.");
}

    // Verifica se os campos obrigatórios foram preenchidos
    if (!$cronogramaId || $titulo === '' || $data === '') {
        exit("Erro: preencha os campos obrigatórios.");
    }

    // Verifica se o cronograma existe
    $sqlVerificar = "SELECT id FROM cronogramas WHERE id = :id";

    $stmtVerificar = $pdo->prepare($sqlVerificar);

    $stmtVerificar->execute([
        ':id' => $cronogramaId
    ]);

    if (!$stmtVerificar->fetch()) {
        exit("Erro: cronograma não encontrado.");
    }

    // Insere a atividade no banco de dados
   $sql = "
    INSERT INTO atividades_cronograma
    (cronograma_id, titulo, data_prevista, observacao, prioridade)
    VALUES
    (:cronograma_id, :titulo, :data_prevista, :observacao, :prioridade)
";

    // Prepara o comando SQL
    $stmt = $pdo->prepare($sql);

    // Executa o cadastro
    $stmt->execute([
        ':cronograma_id' => $cronogramaId,
        ':titulo' => $titulo,
        ':data_prevista' => $data,
        ':observacao' => $observacao,
        ':prioridade' => $prioridade,
    ]);

    // Retorna para a página principal
    header('Location: ../index.php#cronogramas');
    exit;

} else {

    echo "Acesso não permitido.";

}
