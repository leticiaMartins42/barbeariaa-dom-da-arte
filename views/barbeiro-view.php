<?php
// View da tela 3: só HTML. Recebe $barbeiros, $total, $duracao, $erro (opcional), $titulo, $passo e $voltarPara.
require __DIR__ . '/partes/topo.php';
?>

  <form action="barbeiro.php" method="post" style="display:contents">
    <main>
      <h2>Com quem você quer cortar?</h2>

      <?php if (!empty($erro)): ?>
        <p class="erro" role="alert"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <?php foreach ($barbeiros as $b): ?>
        <label class="opcao">
          <input type="radio" name="barbeiro_id" value="<?= (int) $b['id'] ?>" required>
          <span class="bolinha"></span>
          <span class="foto-redonda pequena">
            <?php if (!empty($b['foto'])): ?>
              <img src="img/barbeiros/<?= htmlspecialchars($b['foto']) ?>" alt="">
            <?php else: ?>foto<?php endif; ?>
          </span>
          <span class="info">
            <span class="nome"><?= htmlspecialchars($b['nome']) ?></span>
          </span>
        </label>
      <?php endforeach; ?>

      <div class="divisor"><span>ou</span></div>

      <label class="opcao">
        <input type="radio" name="barbeiro_id" value="0" required>
        <span class="bolinha"></span>
        <span class="info">
          <span class="nome">Sem preferência</span>
          <span class="meta">Atendimento com quem estiver mais livre</span>
        </span>
      </label>
    </main>

<?php require __DIR__ . '/partes/barra.php'; ?>
  </form>

<?php require __DIR__ . '/partes/fim.php'; ?>