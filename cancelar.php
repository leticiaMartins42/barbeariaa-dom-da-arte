<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/Disponibilidade.php';
require __DIR__ . '/src/AgendamentoRepositorio.php';

// Só aceita o clique do botão (POST), de quem está identificado e com o código de segurança certo
$acesso = $_SESSION['consulta'] ?? null;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$acesso || $acesso['ate'] < time()) {
    header('Location: consultar.php');
    exit;
}

$csrfRecebido = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
if (!hash_equals($_SESSION['csrf'] ?? '', $csrfRecebido)) {
    header('Location: meus-agendamentos.php');
    exit;
}

$agendamentoId = (int) ($_POST['agendamento_id'] ?? 0);

$repositorio = new AgendamentoRepositorio($pdo, new Disponibilidade($pdo));
$resultado = $repositorio->cancelarPeloCliente($agendamentoId, (int) $acesso['cliente_id']);

$mensagens = [
    'ok' => ['ok', 'Agendamento cancelado. O horário já foi liberado.'],
    'prazo' => ['erro', 'O prazo para cancelar já passou. Fale com a barbearia.'],
    'nao_encontrado' => ['erro', 'Não encontramos esse agendamento.'],
];
[$tipo, $texto] = $mensagens[$resultado];
$_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];

header('Location: meus-agendamentos.php');
exit;