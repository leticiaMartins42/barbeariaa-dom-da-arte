<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ServicoRepositorio.php';

$repositorio = new ServicoRepositorio($pdo);

// O cliente escolheu um serviço e clicou em Próximo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servico = $repositorio->buscarPrincipalPorId((int) ($_POST['servico_id'] ?? 0));

    if ($servico) {
        $_SESSION['agendamento'] = ['servico_id' => (int) $servico['id']];
        header('Location: adicionais.php');
        exit;
    }
}

$servicos = $repositorio->listarPrincipais();

$titulo = 'Agendar horário';
$passo = 1;

require __DIR__ . '/views/agendar-view.php';