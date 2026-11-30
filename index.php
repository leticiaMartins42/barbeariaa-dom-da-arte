<?php
// Controlador da página inicial.
require __DIR__ . '/config/conexao.php';
require __DIR__ . '/src/ServicoRepositorio.php';
require __DIR__ . '/src/BarbeiroRepositorio.php';

$servicos  = (new ServicoRepositorio($pdo))->listarAtivos();
$barbeiros = (new BarbeiroRepositorio($pdo))->listarAtivos();

$titulo = 'Início';
$larga = true;

require __DIR__ . '/views/inicio.php';