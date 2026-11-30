<?php
// View da tela 2: só HTML. Recebe $principal, $adicionais, $titulo, $passo e $voltarPara.
require __DIR__ . '/partes/topo.php';
?>

  <form action="adicionais.php" method="post" style="display:contents">
    <main>
      <h2>Quer adicionar algo?</h2>
      <p class="aviso">Opcional. Você pode marcar mais de um. O serviço <b><?= htmlspecialchars($principal['nome']) ?></b> já está escolhido.</p>

      <?php if (empty($adicionais)): ?>
        <p class="aviso">Não há adicionais disponíveis agora. Siga para o próximo passo.</p>
      <?php endif; ?>

      <?php foreach ($adicionais as $a): ?>
        <label class="opcao caixa">
          <input type="checkbox" name="adicionais[]"
                 value="<?= (int) $a['id'] ?>"
                 data-preco="<?= $a['preco'] ?>"
                 data-duracao="<?= (int) $a['duracao_min'] ?>">
          <span class="bolinha"></span>
          <span class="info">
            <span class="nome"><?= htmlspecialchars($a['nome']) ?></span>
            <span class="meta">+ <?= (int) $a['duracao_min'] ?> min</span>
          </span>
          <span class="preco">+ R$ <?= number_format($a['preco'], 2, ',', '.') ?></span>
        </label>
      <?php endforeach; ?>
    </main>

    <div class="rodape-acao"
         data-base-preco="<?= $principal['preco'] ?>"
         data-base-duracao="<?= (int) $principal['duracao_min'] ?>">
      <div class="resumo-linha">
        <span>Total <b id="total">R$ 0,00</b></span>
        <span>Duração <b id="duracao">0 min</b></span>
      </div>
      <button class="botao" type="submit">Próximo</button>
    </div>
  </form>

  <script src="js/adicionais.js"></script>

<?php require __DIR__ . '/partes/fim.php'; ?>