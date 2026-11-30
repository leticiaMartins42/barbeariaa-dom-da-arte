<?php
// View da tela 1: só HTML. Recebe $servicos, $titulo e $passo do controlador.
require __DIR__ . '/partes/topo.php';
?>

  <form action="agendar.php" method="post" style="display:contents">
    <main>
      <h2>Escolha o serviço</h2>

      <?php foreach ($servicos as $i => $s): ?>
        <label class="opcao">
          <input type="radio" name="servico_id"
                 value="<?= (int) $s['id'] ?>"
                 data-preco="<?= $s['preco'] ?>"
                 data-duracao="<?= (int) $s['duracao_min'] ?>"
                 <?= $i === 0 ? 'checked' : '' ?>>
          <span class="bolinha"></span>
          <span class="info">
            <span class="nome"><?= htmlspecialchars($s['nome']) ?></span>
            <span class="meta"><?= (int) $s['duracao_min'] ?> min</span>
          </span>
          <span class="preco">R$ <?= number_format($s['preco'], 2, ',', '.') ?></span>
        </label>
      <?php endforeach; ?>
    </main>

    <div class="rodape-acao">
      <div class="resumo-linha">
        <span>Total <b id="total">R$ 0,00</b></span>
        <span>Duração <b id="duracao">0 min</b></span>
      </div>
      <button class="botao" type="submit">Próximo</button>
    </div>
  </form>

  <script src="js/agendar.js"></script>

<?php require __DIR__ . '/partes/fim.php'; ?>