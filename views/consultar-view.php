<?php
// View: Consultar meu agendamento. Só HTML.
// Recebe: $nome, $telefone, $erro, $titulo, $voltarPara.
require __DIR__ . '/partes/topo.php';
?>

  <form action="consultar.php" method="post" style="display:contents" novalidate>
    <main>
      <h2>Consultar meu agendamento</h2>
      <p class="aviso">Digite o mesmo nome e telefone que você usou ao agendar.</p>

      <?php if ($erro !== null): ?>
        <p class="erro" role="alert"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <div class="campo">
        <label class="campo-rotulo" for="nome">Nome completo</label>
        <input id="nome" name="nome" type="text" maxlength="100" autocomplete="name"
               placeholder="Seu nome" value="<?= htmlspecialchars($nome) ?>">
      </div>

      <div class="campo">
        <label class="campo-rotulo" for="telefone">Telefone com DDD</label>
        <input id="telefone" name="telefone" type="tel" inputmode="tel" maxlength="20" autocomplete="tel"
               placeholder="(00) 00000-0000" value="<?= htmlspecialchars($telefone) ?>">
      </div>
    </main>

    <div class="rodape-acao">
      <button class="botao" type="submit">Consultar</button>
    </div>
  </form>

  <script src="js/dados.js"></script>

<?php require __DIR__ . '/partes/fim.php'; ?>