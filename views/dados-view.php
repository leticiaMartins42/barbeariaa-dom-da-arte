<?php
// View da tela 5: só HTML.
// Recebe: $nome, $telefone, $erros (lista por campo), $quando, $total, $duracao, $titulo, $passo, $voltarPara.
require __DIR__ . '/partes/topo.php';
?>

  <form action="dados.php" method="post" style="display:contents" novalidate>
    <main>
      <h2>Seus dados</h2>
      <p class="aviso">É só para identificar o seu horário de <b><?= htmlspecialchars($quando) ?></b>. Não precisa criar conta.</p>

      <div class="campo">
        <label class="campo-rotulo" for="nome">Nome completo</label>
        <input id="nome" name="nome" type="text" maxlength="100" autocomplete="name"
               placeholder="Seu nome" value="<?= htmlspecialchars($nome) ?>"
               <?= isset($erros['nome']) ? 'aria-invalid="true" aria-describedby="erro-nome"' : '' ?>>
        <?php if (isset($erros['nome'])): ?>
          <p class="campo-erro" id="erro-nome" role="alert"><?= htmlspecialchars($erros['nome']) ?></p>
        <?php endif; ?>
      </div>

      <div class="campo">
        <label class="campo-rotulo" for="telefone">Telefone com DDD</label>
        <input id="telefone" name="telefone" type="tel" inputmode="tel" maxlength="20" autocomplete="tel"
               placeholder="(00) 00000-0000" value="<?= htmlspecialchars($telefone) ?>"
               <?= isset($erros['telefone']) ? 'aria-invalid="true" aria-describedby="erro-telefone"' : '' ?>>
        <?php if (isset($erros['telefone'])): ?>
          <p class="campo-erro" id="erro-telefone" role="alert"><?= htmlspecialchars($erros['telefone']) ?></p>
        <?php endif; ?>
      </div>

      <p class="lgpd">Usamos seu nome e telefone só para o atendimento e para você consultar ou cancelar seu horário.</p>
    </main>

<?php $textoBotao = 'Revisar'; require __DIR__ . '/partes/barra.php'; ?>
  </form>

  <script src="js/dados.js"></script>

<?php require __DIR__ . '/partes/fim.php'; ?>