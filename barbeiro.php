<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ServicoRepositorio.php';
require __DIR__ . '/src/BarbeiroRepositorio.php';
require __DIR__ . '/src/AgendamentoEmAndamento.php';

// Precisa ter passado pelos passos 1 e 2
if (empty($_SESSION['agendamento']['servico_id'])) {
    header('Location: agendar.php');
    exit;
}
if (!isset($_SESSION['agendamento']['adicionais'])) {
    header('Location: adicionais.php');
    exit;
}

$barbeiros = (new BarbeiroRepositorio($pdo))->listarAtivos();
$andamento = new AgendamentoEmAndamento(new ServicoRepositorio($pdo));

// O cliente escolheu o barbeiro e clicou em Próximo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $escolhido = $_POST['barbeiro_id'] ?? '';

    // "0" quer dizer "sem preferência"
    if ($escolhido === '0') {
        $_SESSION['agendamento']['barbeiro_id'] = 0;
        header('Location: horario.php');
        exit;
    }

    // Só aceita um barbeiro que está na lista de ativos
    foreach ($barbeiros as $b) {
        if ((string) $b['id'] === $escolhido) {
            $_SESSION['agendamento']['barbeiro_id'] = (int) $b['id'];
            header('Location: horario.php');
            exit;
        }
    }

    $erro = 'Escolha um barbeiro ou "Sem preferência".';
}

$total = $andamento->total();
$duracao = $andamento->duracao();

$titulo = 'Barbeiro';
$passo = 3;
$voltarPara = 'adicionais.php';

require __DIR__ . '/views/barbeiro-view.php';