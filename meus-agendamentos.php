<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/Disponibilidade.php';
require __DIR__ . '/src/AgendamentoRepositorio.php';

// Só entra quem acabou de se identificar em consultar.php (e o acesso vale por 15 minutos)
$acesso = $_SESSION['consulta'] ?? null;
if (!$acesso || $acesso['ate'] < time()) {
    unset($_SESSION['consulta']);
    header('Location: consultar.php');
    exit;
}

// "Sair": apaga o acesso
if (isset($_GET['sair'])) {
    unset($_SESSION['consulta']);
    header('Location: /barbearia/');
    exit;
}

// Código de segurança do botão cancelar (impede que outro site cancele por você)
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];

// Mensagem de "cancelado com sucesso" (ou erro) vinda de cancelar.php
$mensagem = $_SESSION['mensagem'] ?? null;
unset($_SESSION['mensagem']);

$repositorio = new AgendamentoRepositorio($pdo, new Disponibilidade($pdo));
$agora = new DateTimeImmutable();
$horas = $repositorio->horasParaCancelar();

$diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
$mesesCurtos = ['', 'JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];

// Monta uma lista já pronta para a view
$agendamentos = [];
foreach ($repositorio->listarFuturosDoCliente((int) $acesso['cliente_id'], $agora) as $linha) {
    $inicio = new DateTimeImmutable($linha['inicio']);
    $limite = $inicio->modify('-' . $horas . ' hours');

    $agendamentos[] = [
        'id' => (int) $linha['id'],
        'diaNumero' => $inicio->format('j'),
        'mesCurto' => $mesesCurtos[(int) $inicio->format('n')],
        'diaSemana' => ucfirst($diasSemana[(int) $inicio->format('w')]),
        'hora' => $inicio->format('H:i'),
        'barbeiro' => $linha['barbeiro_nome'],
        'servicos' => $linha['servicos'],
        'total' => (float) $linha['valor_previsto'],
        'podeCancelar' => $agora <= $limite,
    ];
}

$titulo = 'Meus agendamentos';
$voltarPara = 'consultar.php';

require __DIR__ . '/views/meus-agendamentos-view.php';