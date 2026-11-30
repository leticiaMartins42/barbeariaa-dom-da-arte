<?php
// View da tela 4: só HTML.
// Recebe: $dias, $nomeMes, $ano, $mesTexto, $mesAnterior, $mesProximo, $primeiroDiaSemana,
//         $dataEscolhida, $rotuloDia, $horarios, $erro, $total, $duracao, $titulo, $passo, $voltarPara.
require __DIR__ . '/partes/topo.php';
?>

  <form action="horario.php" method="post" style="display:contents">
    <main>
      <h2>Escolha o dia e o horário</h2>

      <?php if (!empty($erro)): ?>
        <p class="erro" role="alert"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <div class="calendario">
        <div class="cal-topo">
          <?php if ($mesAnterior): ?>
            <a class="cal-seta" href="horario.php?mes=<?= $mesAnterior ?>" aria-label="Mês anterior">&lsaquo;</a>
          <?php else: ?>
            <span class="cal-seta desligada">&lsaquo;</span>
          <?php endif; ?>

          <span class="cal-mes"><?= htmlspecialchars($nomeMes) ?> <?= (int) $ano ?></span>

          <?php if ($mesProximo): ?>
            <a class="cal-seta" href="horario.php?mes=<?= $mesProximo ?>" aria-label="Próximo mês">&rsaquo;</a>
          <?php else: ?>
            <span class="cal-seta desligada">&rsaquo;</span>
          <?php endif; ?>
        </div>

        <div class="cal-grade">
          <?php foreach (['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $nome): ?>
            <span class="cal-semana"><?= $nome ?></span>
          <?php endforeach; ?>

          <?php for ($i = 0; $i < $primeiroDiaSemana; $i++): ?>
            <span></span>
          <?php endfor; ?>

          <?php foreach ($dias as $numero => $d): ?>
            <?php
              $dataDia = sprintf('%s-%02d', $mesTexto, $numero);
              $classes = 'dia ' . $d['status'] . ($dataDia === $dataEscolhida ? ' escolhido' : '');
            ?>
            <?php if ($d['status'] === 'livre'): ?>
              <a class="<?= $classes ?>" href="horario.php?mes=<?= $mesTexto ?>&amp;data=<?= $dataDia ?>">
                <?= (int) $numero ?>
                <span class="dia-barra"><i style="width: <?= (int) $d['ocupacao'] ?>%"></i></span>
              </a>
            <?php else: ?>
              <span class="<?= $classes ?>">
                <?= (int) $numero ?>
                <?php if ($d['status'] === 'lotado'): ?>
                  <span class="dia-barra"><i style="width: 100%"></i></span>
                <?php endif; ?>
              </span>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>

        <p class="legenda">A barra mostra quanto do dia já está ocupado.</p>
      </div>

      <?php if ($dataEscolhida): ?>
        <div>
          <p class="etiqueta-horarios"><?= htmlspecialchars($rotuloDia) ?> · <?= (int) $duracao ?> min</p>
          <input type="hidden" name="data" value="<?= htmlspecialchars($dataEscolhida) ?>">

          <div class="horarios">
            <?php foreach ($horarios as $h): ?>
              <label class="horario">
                <input type="radio" name="hora" value="<?= htmlspecialchars($h) ?>" required>
                <span><?= htmlspecialchars($h) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      <?php else: ?>
        <p class="aviso">Escolha um dia disponível para ver os horários.</p>
      <?php endif; ?>
    </main>

<?php require __DIR__ . '/partes/barra.php'; ?>
  </form>

<?php require __DIR__ . '/partes/fim.php'; ?>