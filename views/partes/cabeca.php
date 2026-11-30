<?php
// Abertura comum a todas as páginas: <head>, <body>, caixa da página e listra.
// Variáveis: $titulo (texto), $larga (true para páginas largas, como a inicial).
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titulo) ?> · Barbearia Dom da Arte</title>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="pagina <?= !empty($larga) ? 'larga' : '' ?>">

  <div class="listra"></div>