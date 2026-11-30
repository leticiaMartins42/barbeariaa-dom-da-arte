<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/Disponibilidade.php';
require __DIR__ . '/src/AgendamentoRepositorio.php';
require __DIR__ . '/src/ValidadorCliente.php';

// O comprovante só aparece para quem acabou de agendar (o número fica na sessão, não na URL)
$id = (int) ($_SESSION['ultimo_agendamento'] ?? 0);
if ($id <= 0) {
    header('Location: agendar.php');
    exit;
}

$repositorio = new AgendamentoRepositorio($pdo, new Disponibilidade($pdo));
$ag = $repositorio->buscarParaComprovante($id);

if (!$ag) {
    header('Location: agendar.php');
    exit;
}

// ---------- textos prontos para a view ----------
$inicio = new DateTimeImmutable($ag['inicio']);
$fim = new DateTimeImmutable($ag['fim']);

$diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
$mesesCurtos = ['', 'JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];

$codigo = str_pad((string) $ag['id'], 5, '0', STR_PAD_LEFT);
$diaNumero = $inicio->format('j');
$mesCurto = $mesesCurtos[(int) $inicio->format('n')];
$diaSemanaNome = ucfirst($diasSemana[(int) $inicio->format('w')]);
$horaInicio = $inicio->format('H:i');
$horaFim = $fim->format('H:i');
$telefone = ValidadorCliente::formatarTelefone($ag['cliente_telefone']);
$duracao = (int) (($fim->getTimestamp() - $inicio->getTimestamp()) / 60);

// Texto para o cliente guardar no próprio WhatsApp
$textoWhatsapp = "Agendamento {$ag['unidade_nome']}\n"
    . "Nº {$codigo}\n"
    . "{$diaSemanaNome}, " . $inicio->format('d/m/Y') . " às {$horaInicio}\n"
    . "Barbeiro: {$ag['barbeiro_nome']}\n"
    . "Total: R$ " . number_format((float) $ag['valor_previsto'], 2, ',', '.') . " (pagamento na barbearia)";
$linkWhatsapp = 'https://wa.me/?text=' . rawurlencode($textoWhatsapp);

$titulo = 'Agendamento confirmado';
$nomeArquivo = 'comprovante-dom-da-arte-' . $codigo;

require __DIR__ . '/views/comprovante-view.php';