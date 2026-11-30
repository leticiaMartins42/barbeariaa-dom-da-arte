<?php
// Barra de baixo com total, duração e botão. Usada dentro do <form>.
// Variáveis: $total (número), $duracao (minutos) e, se quiser, $textoBotao.
?>
    <div class="rodape-acao">
      <div class="resumo-linha">
        <span>Total <b>R$ <?= number_format($total, 2, ',', '.') ?></b></span>
        <span>Duração <b><?= (int) $duracao ?> min</b></span>
      </div>
      <button class="botao" type="submit"><?= htmlspecialchars($textoBotao ?? 'Próximo') ?></button>
    </div>