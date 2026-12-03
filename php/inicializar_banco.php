
<?php

// Impede a execução deste arquivo pelo navegador.
// Ele deve ser executado somente pelo terminal.
if (PHP_SAPI !== 'cli') {
    exit("Este arquivo deve ser executado pelo terminal.");
}

// Inclui a conexão com o banco de dados.
require_once __DIR__ . '/config.php';

// Habilita as chaves estrangeiras do SQLite.
$pdo->exec("PRAGMA foreign_keys = ON");

try {

    // Inicia uma transação.
    $pdo->beginTransaction();

    // Cria a tabela de tarefas.
    $sqlTarefas = "
        CREATE TABLE IF NOT EXISTS tarefas (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            titulo TEXT NOT NULL,
            data_previsao TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'pendente'
        )
    ";

    $pdo->exec($sqlTarefas);

    // Cria a tabela de cronogramas.
    $sqlCronogramas = "
        CREATE TABLE IF NOT EXISTS cronogramas (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            titulo TEXT NOT NULL,
            descricao TEXT,
            data_criacao TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ";

    $pdo->exec($sqlCronogramas);

    // Cria a tabela de atividades dos cronogramas.
    $sqlAtividades = "
        CREATE TABLE IF NOT EXISTS atividades_cronograma (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            cronograma_id INTEGER NOT NULL,
            titulo TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'pendente'
                CHECK (status IN ('pendente', 'em_andamento', 'concluida')),
            data_prevista TEXT NOT NULL,
            observacao TEXT,
            prioridade TEXT NOT NULL DEFAULT 'media'
                CHECK (prioridade IN ('alta', 'media', 'baixa')),
            FOREIGN KEY (cronograma_id)
                REFERENCES cronogramas(id)
                ON DELETE CASCADE
        )
    ";

    $pdo->exec($sqlAtividades);

    // Confirma a criação das tabelas.
    $pdo->commit();

    echo "Banco de dados inicializado com sucesso!";

} catch (PDOException $erro) {

    // Desfaz as alterações se ocorrer algum erro.
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "Erro ao inicializar o banco: " . $erro->getMessage();
}
