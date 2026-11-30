<?php
// Topo das telas do agendamento: cabeça, botão Voltar e barra de passos.
// Variáveis esperadas: $titulo e $passo (1 a 6).
$totalPassos = 6;
require __DIR__ . '/cabeca.php';
?>

  <header class="topo">
    <a class="voltar" href="<?= htmlspecialchars($voltarPara ?? '/barbearia/') ?>">&lsaquo; Voltar</a>
    <span class="marca">
      <span class="logo"><img src="img/logo.jpg" alt="Logo da Barbearia Dom da Arte"></span>
      <span class="titulo-marca">Dom da Arte</span>
    </span>
  </header>

  <?php if (isset($passo)): ?>
    <div class="passos">
      <div class="passos-barras">
        <?php for ($i = 1; $i <= $totalPassos; $i++): ?>
          <span class="<?= $i <= $passo ? 'feito' : '' ?>"></span>
        <?php endfor; ?>
      </div>
      <div class="passos-texto">Passo <?= (int) $passo ?> de <?= $totalPassos ?></div>
    </div>
  <?php endif; ?>