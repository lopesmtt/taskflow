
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
    // Recebe os dados e remove espaços desnecessários
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    // Verifica se o título foi preenchido
    if ($titulo === '') {
        exit("Erro: informe o nome do cronograma.");
    }

    // Insere o cronograma no banco de dados
    $sql = "INSERT INTO cronogramas (titulo, descricao)
            VALUES (:titulo, :descricao)";

    // Prepara o comando SQL
    $stmt = $pdo->prepare($sql);

    // Executa o comando com os valores recebidos
    $stmt->execute([
        ':titulo' => $titulo,
        ':descricao' => $descricao
    ]);

    // Retorna para a página principal
    header('Location: ../index.php');
    exit;

} else {

    echo "Acesso não permitido.";

}
