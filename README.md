# TaskFlow — Gerenciador de Tarefas e Cronogramas

O **TaskFlow** é uma aplicação web desenvolvida para organizar tarefas e acompanhar atividades por meio de cronogramas independentes.

O projeto foi desenvolvido com PHP, SQLite, HTML, CSS e JavaScript, com o objetivo de praticar desenvolvimento web, integração com banco de dados e operações CRUD.

## Funcionalidades

### Gerenciamento de tarefas
- Cadastro de tarefas.
- Edição de tarefas.
- Exclusão de tarefas.
- Definição de data prevista.
- Acompanhamento de status.
- Visualização de tarefas pendentes e concluídas.

### Gerenciamento de cronogramas
- Criação de múltiplos cronogramas independentes.
- Edição e exclusão de cronogramas.
- Cadastro de atividades em cada cronograma.
- Edição e exclusão de atividades.
- Definição de datas previstas.
- Campo de observações.
- Classificação por prioridade: alta, média e baixa.
- Alteração do status das atividades.

### Organização e interface
- Painel principal com indicadores de tarefas.
- Tabelas para visualização das atividades.
- Interface responsiva.
- Organização das atividades por status, prioridade e data.

## Tecnologias utilizadas

| Tecnologia | Aplicação |
|---|---|
| PHP | Lógica e processamento do sistema |
| SQLite | Banco de dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e responsividade |
| JavaScript | Interações da interface |
| Git e GitHub | Versionamento e hospedagem do código |

## Estrutura do projeto

```text
taskflow/
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── php/
│   ├── config.php
│   ├── criar.php
│   ├── editar.php
│   ├── excluir.php
│   ├── criar_cronograma.php
│   ├── criar_atividade.php
│   ├── editar_cronograma.php
│   ├── editar_atividade.php
│   └── ...
│
├── index.php
└── .gitignore
```

## Ambiente de desenvolvimento

- Windows
- PHP 8.5
- SQLite
- Visual Studio Code

## Execução local

Para executar o servidor PHP integrado, utilize:

```powershell
php -S localhost:8000
```

Depois, acesse:

```text
http://localhost:8000
```

**Observação:** o repositório não inclui o banco SQLite nem os scripts temporários de criação e migração. A preparação do banco para uma instalação nova ainda precisa ser documentada e disponibilizada.

## Objetivo do projeto

O TaskFlow faz parte do meu processo de desenvolvimento de competências em programação, com foco em desenvolvimento web, lógica de programação, integração com banco de dados e construção de aplicações funcionais.

## Autor

**lopesmtt**

GitHub: https://github.com/lopesmtt

## Status

Projeto funcional em desenvolvimento contínuo.
