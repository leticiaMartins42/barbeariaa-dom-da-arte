<?php
session_start();
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ValidadorCliente.php';
require __DIR__ . '/src/ClienteRepositorio.php';
require __DIR__ . '/src/TentativasAcesso.php';

$nome = '';
$telefone = '';
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomeDigitado = is_string($_POST['nome'] ?? null) ? $_POST['nome'] : '';
    $telefoneDigitado = is_string($_POST['telefone'] ?? null) ? $_POST['telefone'] : '';

    $nome = ValidadorCliente::limparNome($nomeDigitado);
    $telefoneLimpo = ValidadorCliente::limparTelefone($telefoneDigitado);
    $telefone = $telefoneDigitado;

    if (!ValidadorCliente::nomeValido($nome) || $telefoneLimpo === null) {
        // Dados mal digitados: nem chega ao banco, e não conta como tentativa errada
        $erro = 'Digite seu nome completo e o telefone com DDD.';
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0';
        $tentativas = new TentativasAcesso($pdo, 'consulta');

        if ($tentativas->bloqueado($ip, $telefoneLimpo)) {
            $erro = 'Muitas tentativas. Aguarde ' . TentativasAcesso::MINUTOS . ' minutos e tente de novo.';
        } else {
            $cliente = (new ClienteRepositorio($pdo))->buscarPorTelefoneENome($telefoneLimpo, $nome);

            if ($cliente === false) {
                $tentativas->registrarFalha($ip, $telefoneLimpo);
                // Mesma mensagem para "telefone não existe" e "nome não confere" (não revela qual)
                $erro = 'Não encontramos agendamento com esse nome e telefone.';
            } else {
                session_regenerate_id(true);
                $_SESSION['consulta'] = [
                    'cliente_id' => (int) $cliente['id'],
                    'ate' => time() + 15 * 60, // acesso vale por 15 minutos
                ];
                header('Location: meus-agendamentos.php');
                exit;
            }
        }
    }
}

$titulo = 'Consultar agendamento';
$voltarPara = '/barbearia/';

require __DIR__ . '/views/consultar-view.php';