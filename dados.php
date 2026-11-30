<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ServicoRepositorio.php';
require __DIR__ . '/src/AgendamentoEmAndamento.php';
require __DIR__ . '/src/ValidadorCliente.php';

// Precisa ter passado pelos passos anteriores
$a = $_SESSION['agendamento'] ?? [];
if (empty($a['servico_id'])) {
    header('Location: agendar.php');
    exit;
}
if (!isset($a['adicionais'])) {
    header('Location: adicionais.php');
    exit;
}
if (!isset($a['barbeiro_id'])) {
    header('Location: barbeiro.php');
    exit;
}
if (empty($a['data']) || empty($a['hora'])) {
    header('Location: horario.php');
    exit;
}

$andamento = new AgendamentoEmAndamento(new ServicoRepositorio($pdo));
$total = $andamento->total();
$duracao = $andamento->duracao();

// Texto "quarta, 26/11 às 13:00" para lembrar o horário escolhido
$diasSemana = ['domingo', 'segunda', 'terça', 'quarta', 'quinta', 'sexta', 'sábado'];
$dia = new DateTimeImmutable($a['data']);
$quando = $diasSemana[(int) $dia->format('w')] . ', ' . $dia->format('d/m') . ' às ' . $a['hora'];

// Se o cliente voltou a esta tela, mostra o que ele já tinha digitado
$nome = $a['nome'] ?? '';
$telefone = isset($a['telefone']) ? ValidadorCliente::formatarTelefone($a['telefone']) : '';
$erros = [];

// O cliente preencheu e clicou em Revisar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomeDigitado = is_string($_POST['nome'] ?? null) ? $_POST['nome'] : '';
    $telefoneDigitado = is_string($_POST['telefone'] ?? null) ? $_POST['telefone'] : '';

    $nome = ValidadorCliente::limparNome($nomeDigitado);
    $telefoneLimpo = ValidadorCliente::limparTelefone($telefoneDigitado);

    if (!ValidadorCliente::nomeValido($nome)) {
        $erros['nome'] = 'Digite seu nome completo.';
    }
    if ($telefoneLimpo === null) {
        $erros['telefone'] = 'Digite um telefone válido, com DDD.';
    }

    if (empty($erros)) {
        $_SESSION['agendamento']['nome'] = $nome;
        $_SESSION['agendamento']['telefone'] = $telefoneLimpo;
        header('Location: resumo.php');
        exit;
    }

    $telefone = $telefoneDigitado;
}

$titulo = 'Seus dados';
$passo = 5;
$voltarPara = 'horario.php';

require __DIR__ . '/views/dados-view.php';