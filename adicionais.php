<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ServicoRepositorio.php';


// Sem serviço escolhido no passo 1, volta para o começo
if (empty($_SESSION['agendamento']['servico_id'])) {
    header('Location: agendar.php');
    exit;
}

$repositorio = new ServicoRepositorio($pdo);

$principal = $repositorio->buscarPrincipalPorId((int) $_SESSION['agendamento']['servico_id']);
if (!$principal) {
    header('Location: agendar.php');
    exit;
}

$adicionais = $repositorio->listarAdicionais((int) $principal['id']);

// O cliente marcou os adicionais e clicou em Próximo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enviados = $_POST['adicionais'] ?? [];
    if (!is_array($enviados)) {
        $enviados = [];
    }
    $enviados = array_map('intval', $enviados);

    // Guarda só os que realmente existem na lista de adicionais permitidos
    $validos = [];
    foreach ($adicionais as $a) {
        if (in_array((int) $a['id'], $enviados, true)) {
            $validos[] = (int) $a['id'];
        }
    }

    $_SESSION['agendamento']['adicionais'] = $validos;
    header('Location: barbeiro.php');
    exit;
}

$titulo = 'Adicionais';
$passo = 2;
$voltarPara = 'agendar.php';

require __DIR__ . '/views/adicionais-view.php';