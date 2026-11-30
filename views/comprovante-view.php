<?php
// View da tela 7: comprovante. Só HTML.
// Recebe: $ag (dados do agendamento), $codigo, $diaNumero, $mesCurto, $diaSemanaNome, $horaInicio, $horaFim,
//         $telefone, $duracao, $linkWhatsapp, $nomeArquivo, $titulo.
require __DIR__ . '/partes/cabeca.php';
?>

  <header class="topo">
    <span class="marca">
      <span class="logo"><img src="img/logo.jpg" alt="Logo da Barbearia Dom da Arte"></span>
      <span class="titulo-marca">Dom da Arte</span>
    </span>
  </header>

  <main>
    <div class="confirmado">
      <span class="confirmado-icone" aria-hidden="true">&#10003;</span>
      <h2>Agendamento confirmado!</h2>
      <p class="aviso">Guarde este comprovante. Para consultar ou cancelar, use seu nome e telefone.</p>
    </div>

    <!-- Este bloco é o que vira imagem no botão "Baixar" -->
    <section class="ticket" id="comprovante" data-arquivo="<?= htmlspecialchars($nomeArquivo) ?>">
      <div class="ticket-topo">
        <b><?= htmlspecialchars($ag['unidade_nome']) ?></b>
        <?php if (!empty($ag['unidade_endereco'])): ?>
          <span><?= htmlspecialchars($ag['unidade_endereco']) ?></span>
        <?php endif; ?>
        <span class="ticket-codigo">Comprovante Nº <?= htmlspecialchars($codigo) ?></span>
      </div>

      <div class="ticket-quando">
        <div class="ticket-data">
          <b><?= htmlspecialchars($diaNumero) ?></b>
          <span><?= htmlspecialchars($mesCurto) ?></span>
        </div>
        <div class="ticket-hora">
          <span><?= htmlspecialchars($diaSemanaNome) ?></span>
          <b>às <?= htmlspecialchars($horaInicio) ?></b>
          <span>até <?= htmlspecialchars($horaFim) ?> (<?= (int) $duracao ?> min)</span>
        </div>
      </div>

      <dl class="ticket-linhas">
        <div class="ticket-linha">
          <dt>Barbeiro</dt>
          <dd><?= htmlspecialchars($ag['barbeiro_nome']) ?></dd>
        </div>
        <div class="ticket-linha">
          <dt>Cliente</dt>
          <dd><?= htmlspecialchars($ag['cliente_nome']) ?><small><?= htmlspecialchars($telefone) ?></small></dd>
        </div>
      </dl>

      <div class="ticket-servicos">
        <h3>Serviços</h3>
        <?php foreach ($ag['servicos'] as $s): ?>
          <div class="ticket-servico">
            <span><?= htmlspecialchars($s['nome']) ?> <small><?= (int) $s['duracao_min'] ?> min</small></span>
            <b>R$ <?= number_format((float) $s['preco'], 2, ',', '.') ?></b>
          </div>
        <?php endforeach; ?>
        <div class="ticket-total">
          <span>Total</span>
          <b>R$ <?= number_format((float) $ag['valor_previsto'], 2, ',', '.') ?></b>
        </div>
        <p class="ticket-pagamento">Pagamento: <?= htmlspecialchars($ag['forma_pagamento']) ?>, no dia do atendimento.</p>
      </div>
    </section>

    <div class="comprovante-botoes">
      <button class="botao" type="button" id="baixar">Baixar comprovante</button>
      <a class="botao botao-contorno" href="<?= htmlspecialchars($linkWhatsapp) ?>" target="_blank" rel="noopener">Salvar no meu WhatsApp</a>
      <a class="link-voltar-inicio" href="/barbearia/">Voltar ao início</a>
    </div>
    <p class="campo-erro" id="erro-baixar" role="alert" hidden>Não foi possível gerar a imagem. Tire um print da tela.</p>
  </main>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="js/comprovante.js"></script>

<?php require __DIR__ . '/partes/fim.php'; ?>