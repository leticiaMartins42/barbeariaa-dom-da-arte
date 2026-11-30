<?php
// View da tela 6: só HTML.
// Recebe: $servicos, $total, $duracao, $nomeBarbeiro, $diaNumero, $mesCurto, $diaSemanaNome,
//         $quandoHora, $a (nome), $telefone, $titulo, $passo, $voltarPara.
require __DIR__ . '/partes/topo.php';
?>

  <form action="resumo.php" method="post" style="display:contents">
    <main>
      <h2>Confira seu agendamento</h2>

      <section class="ticket">
        <div class="ticket-quando">
          <div class="ticket-data">
            <b><?= htmlspecialchars($diaNumero) ?></b>
            <span><?= htmlspecialchars($mesCurto) ?></span>
          </div>
          <div class="ticket-hora">
            <span><?= htmlspecialchars($diaSemanaNome) ?></span>
            <b>às <?= htmlspecialchars($quandoHora) ?></b>
          </div>
        </div>

        <dl class="ticket-linhas">
          <div class="ticket-linha">
            <dt>Barbeiro</dt>
            <dd><?= htmlspecialchars($nomeBarbeiro) ?></dd>
          </div>
          <div class="ticket-linha">
            <dt>Cliente</dt>
            <dd><?= htmlspecialchars($a['nome']) ?><small><?= htmlspecialchars($telefone) ?></small></dd>
          </div>
        </dl>

        <div class="ticket-servicos">
          <h3>Serviços</h3>
          <?php foreach ($servicos as $s): ?>
            <div class="ticket-servico">
              <span><?= htmlspecialchars($s['nome']) ?> <small><?= (int) $s['duracao_min'] ?> min</small></span>
              <b>R$ <?= number_format((float) $s['preco'], 2, ',', '.') ?></b>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

      <p class="aviso">O pagamento é feito na barbearia, no dia do atendimento.</p>
    </main>

<?php $textoBotao = 'Confirmar agendamento'; require __DIR__ . '/partes/barra.php'; ?>
  </form>

<?php require __DIR__ . '/partes/fim.php'; ?>