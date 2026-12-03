
<?php

// Caminho do banco de dados
$caminhoBanco = __DIR__ . '/../database/taskflow.sqlite';

// Cria a conexão com o SQLite
$pdo = new PDO('sqlite:' . $caminhoBanco);

// Configura o PDO para apresentar erros
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//habilita suporte a chaves estrangeiras no SQLite
$pdo->exec("PRAGMA foreign_keys = ON");