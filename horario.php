<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ServicoRepositorio.php';
require __DIR__ . '/src/AgendamentoEmAndamento.php';
require __DIR__ . '/src/Disponibilidade.php';

// Precisa ter passado pelos passos 1, 2 e 3
if (empty($_SESSION['agendamento']['servico_id'])) {
    header('Location: agendar.php');
    exit;
}
if (!isset($_SESSION['agendamento']['adicionais'])) {
    header('Location: adicionais.php');
    exit;
}
if (!isset($_SESSION['agendamento']['barbeiro_id'])) {
    header('Location: barbeiro.php');
    exit;
}

$andamento = new AgendamentoEmAndamento(new ServicoRepositorio($pdo));
$disponibilidade = new Disponibilidade($pdo);

$total = $andamento->total();
$duracao = $andamento->duracao();
$barbeiroId = (int) $_SESSION['agendamento']['barbeiro_id'];

// ---------- qual mês mostrar ----------
$hoje = new DateTimeImmutable('today');
$primeiroMes = $hoje->modify('first day of this month');
$ultimoMes = $disponibilidade->ultimoDia()->modify('first day of this month');

$mesPedido = $_GET['mes'] ?? substr($_GET['data'] ?? '', 0, 7);
$mes = DateTimeImmutable::createFromFormat('!Y-m', (string) $mesPedido);

if (!$mes || $mes->format('Y-m') !== $mesPedido || $mes < $primeiroMes || $mes > $ultimoMes) {
    $mes = $primeiroMes;
}

// NOVO: aviso vindo do resumo (ex.: horário ocupado por outra pessoa)
$erro = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);

$mesTexto = $mes->format('Y-m');
$anterior = $mes->modify('-1 month');
$proximo = $mes->modify('+1 month');
$mesAnterior = $anterior >= $primeiroMes ? $anterior->format('Y-m') : null;
$mesProximo = $proximo <= $ultimoMes ? $proximo->format('Y-m') : null;

$meses = ['', 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
          'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
$diasSemana = ['domingo', 'segunda', 'terça', 'quarta', 'quinta', 'sexta', 'sábado'];

$nomeMes = $meses[(int) $mes->format('n')];
$ano = (int) $mes->format('Y');
$primeiroDiaSemana = (int) $mes->format('w');

$dias = $disponibilidade->diasDoMes($ano, (int) $mes->format('n'), $duracao, $barbeiroId);

// ---------- o cliente escolheu o horário e clicou em Próximo ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST['data'] ?? '';
    $hora = $_POST['hora'] ?? '';

    $dataValida = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
    if ($dataValida && $dataValida->format('Y-m-d') === $data) {
        $livres = $disponibilidade->horariosDoDia($data, $duracao, $barbeiroId);

        // Só aceita um horário que realmente está livre
        if (in_array($hora, $livres, true)) {
            $_SESSION['agendamento']['data'] = $data;
            $_SESSION['agendamento']['hora'] = $hora;
            header('Location: dados.php');
            exit;
        }
    }

    $erro = 'Esse horário não está mais disponível. Escolha outro.';
}

// ---------- horários do dia escolhido ----------
$dataEscolhida = null;
$horarios = [];
$rotuloDia = '';

$dataPedida = $_GET['data'] ?? $_POST['data'] ?? '';
$dia = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $dataPedida);

if ($dia && $dia->format('Y-m-d') === $dataPedida) {
    $horarios = $disponibilidade->horariosDoDia($dataPedida, $duracao, $barbeiroId);

    if (!empty($horarios)) {
        $dataEscolhida = $dataPedida;
        $rotuloDia = ucfirst($diasSemana[(int) $dia->format('w')]) . ', '
            . $dia->format('j') . ' de ' . strtolower($meses[(int) $dia->format('n')]);
    }
}

$titulo = 'Dia e horário';
$passo = 4;
$voltarPara = 'barbeiro.php';

require __DIR__ . '/views/horario-view.php';