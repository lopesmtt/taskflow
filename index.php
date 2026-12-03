
<?php

// Inicia a sessão
session_start();

// Gera um token CSRF caso ainda não exista
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Inclui a conexão com o banco de dados
require_once __DIR__ . '/php/config.php';

// Consulta as tarefas cadastradas
$sql = "SELECT * FROM tarefas ORDER BY id DESC";

// Executa a consulta
$stmt = $pdo->query($sql);

// Recupera todas as tarefas
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Consulta os cronogramas cadastrados
$sqlCronogramas = "SELECT * FROM cronogramas ORDER BY id DESC";

$stmtCronogramas = $pdo->query($sqlCronogramas);

// Recupera todos os cronogramas
$cronogramas = $stmtCronogramas->fetchAll(PDO::FETCH_ASSOC);

// Conta o total de tarefas
$totalTarefas = count($tarefas);

// Conta as tarefas pendentes
$sqlPendentes = "SELECT COUNT(*) FROM tarefas WHERE status = 'pendente'";
$stmtPendentes = $pdo->query($sqlPendentes);
$totalPendentes = $stmtPendentes->fetchColumn();

// Conta as tarefas concluídas
$sqlConcluidas = "SELECT COUNT(*) FROM tarefas WHERE status = 'concluida'";
$stmtConcluidas = $pdo->query($sqlConcluidas);
$totalConcluidas = $stmtConcluidas->fetchColumn();


$totalTarefas = count($tarefas);


?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Gerenciador de Tarefas</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="dashboard-layout">

    <!-- Menu lateral -->
    <aside class="sidebar" id="sidebar">

    <button type="button" id="close-menu" aria-label="Fechar menu">
    ×
    </button>
        <h2>TaskFlow</h2>

        <p class="sidebar-description">Gerenciador de tarefas</p>

        <nav>
            <a href="#inicio">Início</a>
            <a href="#cronogramas">Cronogramas</a>
            <a href="#tarefas">Minhas tarefas</a>
            <a href="#nova-tarefa">Adicionar tarefa</a>
        </nav>

    </aside>

    <!-- Conteúdo do dashboard -->
    <div class="dashboard-content">

        <header id="inicio">


        <button 
            type="button"
            id="menu-toggle"
            aria-label="Abrir menu"
            aria-expanded="false"
            aria-controls="sidebar"
            >
            ☰
    </button>

    <h1>TaskFlow</h1>
            <p>Organize suas tarefas e acompanhe sua produtividade</p>
        </header>

        <main class="dashboard-main">


<!-- Indicadores do dashboard -->
<div class="dashboard-cards">

    <article class="indicator-card">
        <h3>Total de tarefas</h3>
        <p><?= $totalTarefas ?></p>
    </article>

    <article class="indicator-card">
        <h3>Tarefas pendentes</h3>
        <p><?= $totalPendentes ?></p>
    </article>

    <article class="indicator-card">
        <h3>Tarefas concluídas</h3>
        <p><?= $totalConcluidas ?></p>
    </article>

</div>

<!-- Cadastro de cronogramas -->
<section id="cronogramas">

    <h2>Meus cronogramas</h2>

    <h3>Criar novo cronograma</h3>

    <form action="php/criar_cronograma.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="titulo-cronograma">Nome do cronograma</label>

        <input
            type="text"
            id="titulo-cronograma"
            name="titulo"
            placeholder="Ex.: Estudos de programação"
            required
        >

        <label for="descricao-cronograma">Descrição</label>

        <textarea
    id="descricao-cronograma"
    name="descricao"
    placeholder="Descreva o objetivo deste cronograma..."></textarea>

        <button type="submit">
            Criar cronograma
        </button>

    </form>

</section>

<!-- Lista de cronogramas -->
<h3>Cronogramas cadastrados</h3>

<?php if (count($cronogramas) > 0): ?>

    <?php foreach ($cronogramas as $cronograma): ?>

        <article>

            <h3>
                <?= htmlspecialchars($cronograma['titulo'], ENT_QUOTES, 'UTF-8') ?>
            </h3>

            <p>
                <?= htmlspecialchars($cronograma['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </p>
            <a   class="botao-editar-cronograma"  href="php/editar_cronograma.php?id=<?= (int) $cronograma['id'] ?>">
    Editar cronograma
</a>
</a>

<?php
// Consulta as atividades deste cronograma
$sqlAtividades = "
    SELECT * FROM atividades_cronograma
    WHERE cronograma_id = :cronograma_id
    ORDER BY
        CASE
            WHEN status = 'concluida' THEN 1
            WHEN status = 'em_andamento' THEN 2
            WHEN status = 'pendente' THEN 3
        END ASC,

        CASE
            WHEN prioridade = 'alta' THEN 1
            WHEN prioridade = 'media' THEN 2
            WHEN prioridade = 'baixa' THEN 3
        END ASC,

        data_prevista ASC
";

// Prepara a consulta
$stmtAtividades = $pdo->prepare($sqlAtividades);

// Executa a consulta
$stmtAtividades->execute([
    ':cronograma_id' => $cronograma['id']
]);

// Recupera as atividades
$atividades = $stmtAtividades->fetchAll(PDO::FETCH_ASSOC);
?>

</select>
<!-- Formulário para adicionar atividades -->
<h4>Adicionar atividade</h4>

<form action="php/criar_atividade.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <input
        type="hidden"
        name="cronograma_id"
        value="<?= (int) $cronograma['id'] ?>"
    >

    <label for="titulo-atividade-<?= (int) $cronograma['id'] ?>">
        Nome da atividade
    </label>

    <input
        type="text"
        id="titulo-atividade-<?= (int) $cronograma['id'] ?>"
        name="titulo"
        placeholder="Ex.: Estudar Python"
        required
    >

    <label for="data-atividade-<?= (int) $cronograma['id'] ?>">
        Data prevista
    </label>

    <input
        type="date"
        id="data-atividade-<?= (int) $cronograma['id'] ?>"
        name="data_prevista"
        required
    >
    <label for="prioridade">Prioridade:</label>

<select name="prioridade" id="prioridade" required>
    <option value="alta">Alta</option>
    <option value="media" selected>Média</option>
    <option value="baixa">Baixa</option>
</select>

    <label for="observacao-atividade-<?= (int) $cronograma['id'] ?>">
        Observação
    </label>

    <textarea
        id="observacao-atividade-<?= (int) $cronograma['id'] ?>"
        name="observacao"
        placeholder="Descreva os detalhes da atividade..."
    ></textarea>

    <button type="submit">
        Adicionar atividade
    </button>

</form>
<!-- Tabela de atividades -->
<h4>Atividades do cronograma</h4>

<?php if (count($atividades) > 0): ?>

    <div class="cronograma-table-container">
    <table class="cronograma-table">
        <caption>TESTE DE ESTILO DA TABELA</caption>

            <thead>
                <tr>
                    <th>Atividade</th>
                    <th>Status</th>
                    <th>Prioridade</th>
                    <th>Data</th>
                    <th>Observação</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($atividades as $atividade): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($atividade['titulo'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
    <?php
    if ($atividade['status'] === 'pendente') {
        echo 'Pendente';
    } elseif ($atividade['status'] === 'em_andamento') {
        echo 'Em andamento';
    } else {
        echo 'Concluída';
    }
    ?>
</td>

<td>
    <?php
    if ($atividade['prioridade'] === 'alta') {
        echo 'Alta';
    } elseif ($atividade['prioridade'] === 'media') {
        echo 'Média';
    } else {
        echo 'Baixa';
    }
    ?>
</td>
<td>
    <?= htmlspecialchars($atividade['data_prevista'], ENT_QUOTES, 'UTF-8') ?>
</td>

<td>
    <?= htmlspecialchars($atividade['observacao'] ?? '', ENT_QUOTES, 'UTF-8') ?>
</td>

<td>
    <div class="cronograma-acoes">

        <a
            class="botao-editar-atividade"
            href="php/editar_atividade.php?id=<?= (int) $atividade['id'] ?>"
        >
            Editar atividade
        </a>

        <form
            action="php/excluir_atividade.php"
            method="POST"
            onsubmit="return confirm('Tem certeza que deseja excluir esta atividade?')"
        >
            <input
                type="hidden"
                name="id"
                value="<?= (int) $atividade['id'] ?>"
            >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit">
                Excluir atividade
            </button>
        </form>

    </div>
</td>


                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php else: ?>

    <p>Este cronograma ainda não possui atividades.</p>

<?php endif; ?>
        </article>

    <?php endforeach; ?>

<?php else: ?>

    <p>Nenhum cronograma cadastrado.</p>

<?php endif; ?>

            <!-- Lista de tarefas -->
            <section id="tarefas">

                <h2>Lista de tarefas</h2>

                <?php if (count($tarefas) > 0): ?>

                    <?php foreach ($tarefas as $tarefa): ?>

                        <article>

                            <h3>
                                <?= htmlspecialchars($tarefa['titulo'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p>
                                Data:
                                <?= htmlspecialchars($tarefa['data_previsao'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="task-status <?= $tarefa['status'] === 'concluida' ? 'completed' : 'pending' ?>">
                                <?php if ($tarefa['status'] === 'concluida'): ?>
                                    Concluída 
                                    <?php else: ?>
                                        Pendente 
                                <?php endif; ?>
                                



                                
                            </p>

                            <!-- Alterar status -->
                            <form action="php/alterar_status.php" method="POST">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $tarefa['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                                >

                            <button type="submit">
                                <?= $tarefa['status'] === 'concluida' ? 'Reabrir tarefa' : 'Marcar como concluída' ?>
                            </button>       

                            </form>

                            <!-- Editar tarefa -->
                            <a class="botao-editar-tarefa" href="php/editar.php?id=<?= (int) $tarefa['id'] ?>">                                Editar tarefa
                            </a>

                            <!-- Excluir tarefa -->
                            <form
                                action="php/excluir.php"
                                method="POST"
                                onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?')"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $tarefa['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <button type="submit">
                                    Excluir tarefa
                                </button>

                            </form>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Nenhuma tarefa cadastrada.</p>

                <?php endif; ?>

            </section>

            <!-- Cadastro de tarefas -->
            <section id="nova-tarefa">

                <h2>Nova tarefa</h2>

                <form action="php/criar.php" method="POST"  id="form-tarefa" >

                    <label for="titulo">Nome da tarefa</label>

                    <input
                        type="text"
                        id="titulo"
                        name="titulo"
                        placeholder="Digite sua tarefa..."
                        required
                    >

                    <label for="data">Data de previsão</label>

                    <input
                        type="text"
                        id="data"
                        name="data"
                        required
                    >

                    <button type="submit">
                        Adicionar tarefa
                    </button>

                </form>

            </section>

        </main>

    </div>

</div>

<script src="js/script.js"></script>
</body>
</html>
