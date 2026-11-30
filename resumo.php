<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ServicoRepositorio.php';
require __DIR__ . '/src/BarbeiroRepositorio.php';
require __DIR__ . '/src/AgendamentoEmAndamento.php';
require __DIR__ . '/src/Disponibilidade.php';
require __DIR__ . '/src/AgendamentoRepositorio.php';
require __DIR__ . '/src/ValidadorCliente.php';

// Precisa ter passado por todos os passos anteriores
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
if (empty($a['nome']) || empty($a['telefone'])) {
    header('Location: dados.php');
    exit;
}

$andamento = new AgendamentoEmAndamento(new ServicoRepositorio($pdo));
$servicos = $andamento->servicosEscolhidos();
$total = $andamento->total();
$duracao = $andamento->duracao();

// POST = o cliente clicou em "Confirmar agendamento"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repositorio = new AgendamentoRepositorio($pdo, new Disponibilidade($pdo));

    try {
        $id = $repositorio->criar(
            $a['nome'],
            $a['telefone'],
            (int) $a['barbeiro_id'],
            $a['data'],
            $a['hora'],
            $servicos
        );
    } catch (HorarioIndisponivelException $e) {
        // Alguém pegou o horário um instante antes: volta para escolher outro
        unset($_SESSION['agendamento']['hora']);
        $_SESSION['aviso'] = 'Esse horário acabou de ser ocupado. Escolha outro, por favor.';
        header('Location: horario.php');
        exit;
    }

    // Deu certo: guarda só o número e limpa o resto
    $_SESSION['ultimo_agendamento'] = $id;
    unset($_SESSION['agendamento']);
    header('Location: comprovante.php');
    exit;
}

// GET = mostra o resumo para conferir
$barbeiro = null;
if ((int) $a['barbeiro_id'] > 0) {
    $barbeiro = (new BarbeiroRepositorio($pdo))->buscarPorId((int) $a['barbeiro_id']);
}
$nomeBarbeiro = $barbeiro ? $barbeiro['nome'] : 'Sem preferência';

$diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
$dia = new DateTimeImmutable($a['data']);
$mesesCurtos = ['', 'JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];
$diaNumero = $dia->format('j');
$mesCurto = $mesesCurtos[(int) $dia->format('n')];
$diaSemanaNome = ucfirst($diasSemana[(int) $dia->format('w')]);
$quandoHora = $a['hora'];
$telefone = ValidadorCliente::formatarTelefone($a['telefone']);

$titulo = 'Resumo';
$passo = 6;
$voltarPara = 'dados.php';

require __DIR__ . '/views/resumo-view.php';