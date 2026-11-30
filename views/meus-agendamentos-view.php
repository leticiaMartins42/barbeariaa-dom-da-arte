<?php
// View: lista dos agendamentos futuros do cliente. Só HTML.
// Recebe: $agendamentos (lista pronta), $mensagem, $csrf, $horas, $titulo, $voltarPara.
require __DIR__ . '/partes/topo.php';
?>

  <main>
    <h2>Meus agendamentos</h2>

    <?php if ($mensagem): ?>
      <p class="<?= $mensagem['tipo'] === 'ok' ? 'sucesso' : 'erro' ?>" role="alert"><?= htmlspecialchars($mensagem['texto']) ?></p>
    <?php endif; ?>

    <?php if (empty($agendamentos)): ?>
      <p class="aviso">Você não tem nenhum horário marcado.</p>
      <a class="botao botao-contorno botao-linha" href="agendar.php">Agendar um horário</a>
    <?php else: ?>
      <p class="aviso">Você pode cancelar até <?= (int) $horas ?> horas antes do horário.</p>

      <?php foreach ($agendamentos as $ag): ?>
        <section class="meu-agendamento">
          <div class="ticket-quando">
            <div class="ticket-data">
              <b><?= htmlspecialchars($ag['diaNumero']) ?></b>
              <span><?= htmlspecialchars($ag['mesCurto']) ?></span>
            </div>
            <div class="ticket-hora">
              <span><?= htmlspecialchars($ag['diaSemana']) ?></span>
              <b>às <?= htmlspecialchars($ag['hora']) ?></b>
            </div>
          </div>

          <dl class="ticket-linhas">
            <div class="ticket-linha">
              <dt>Barbeiro</dt>
              <dd><?= htmlspecialchars($ag['barbeiro']) ?></dd>
            </div>
            <div class="ticket-linha">
              <dt>Serviços</dt>
              <dd><?= htmlspecialchars($ag['servicos']) ?></dd>
            </div>
            <div class="ticket-linha">
              <dt>Total</dt>
              <dd>R$ <?= number_format($ag['total'], 2, ',', '.') ?></dd>
            </div>
          </dl>

          <div class="meu-agendamento-acao">
            <?php if ($ag['podeCancelar']): ?>
              <form action="cancelar.php" method="post" class="form-cancelar"
                    data-quando="<?= htmlspecialchars($ag['diaSemana'] . ', ' . $ag['diaNumero'] . ' de ' . strtolower($ag['mesCurto']) . ' às ' . $ag['hora']) ?>">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                <input type="hidden" name="agendamento_id" value="<?= (int) $ag['id'] ?>">
                <button class="botao botao-contorno" type="submit">Cancelar este horário</button>
              </form>
            <?php else: ?>
              <p class="aviso">O prazo para cancelar já passou. Fale com a barbearia.</p>
            <?php endif; ?>
          </div>
        </section>
      <?php endforeach; ?>
    <?php endif; ?>

    <a class="link-voltar-inicio" href="meus-agendamentos.php?sair=1">Sair</a>
  </main>

  <!-- Aviso flutuante de confirmação (aberto pelo js/meus-agendamentos.js) -->
  <dialog id="confirmar-cancelamento" class="modal" aria-labelledby="modal-titulo">
    <h3 id="modal-titulo">Cancelar horário?</h3>
    <p>Tem certeza que deseja cancelar o horário de <b id="modal-quando"></b>?</p>
    <div class="modal-botoes">
      <button class="botao botao-contorno" type="button" id="modal-voltar">Voltar</button>
      <button class="botao" type="button" id="modal-confirmar">Sim, cancelar</button>
    </div>
  </dialog>

  <script src="js/meus-agendamentos.js"></script>

<?php require __DIR__ . '/partes/fim.php'; ?>