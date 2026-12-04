
<?php

// Identifica o ambiente de execução.
$host = $_SERVER['HTTP_HOST'] ?? '';

$ambienteProducao = (
    $host === 'taskflowapp.infinityfreeapp.com'
);

// Seleciona o banco conforme o ambiente.
if ($ambienteProducao) {
    $caminhoBanco = __DIR__ . '/../database/taskflow_producao.sqlite';
} else {
    $caminhoBanco = __DIR__ . '/../database/taskflow.sqlite';
}

// Verifica se o banco existe.
if (!file_exists($caminhoBanco)) {
    throw new RuntimeException("Banco de dados não encontrado.");
}

// Cria a conexão com o SQLite.
$pdo = new PDO('sqlite:' . $caminhoBanco);

// Configura o PDO para apresentar erros.
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Habilita suporte a chaves estrangeiras no SQLite.
$pdo->exec("PRAGMA foreign_keys = ON");
