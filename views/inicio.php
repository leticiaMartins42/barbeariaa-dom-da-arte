<?php
// View da página inicial: só HTML. Recebe $servicos, $barbeiros, $titulo e $larga.
require __DIR__ . '/partes/cabeca.php';
?>

  <header class="topo topo-fixo">
    <a class="marca" href="#inicio">
      <span class="logo"><img src="img/logo.jpg" alt="Logo da Barbearia Dom da Arte"></span>
      <span class="titulo-marca">Dom da Arte</span>
    </a>

    <nav class="menu-computador" aria-label="Menu principal">
      <a href="#servicos">Serviços</a>
      <a href="#barbeiros">Barbeiros</a>
      <a href="#avaliacoes">Avaliações</a>
      <a href="#local">Localização</a>
      <a href="#consultar">Consultar ou cancelar</a>
    </nav>

    <details class="menu-celular">
      <summary aria-label="Abrir menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
      </summary>
      <nav aria-label="Menu principal">
        <a href="#servicos">Serviços</a>
        <a href="#barbeiros">Barbeiros</a>
        <a href="#avaliacoes">Avaliações</a>
        <a href="#instagram">Instagram</a>
        <a href="#local">Localização</a>
        <a href="#consultar">Consultar ou cancelar</a>
      </nav>
    </details>
  </header>

  <section id="inicio" class="abertura">
    <span class="logo logo-grande"><img src="img/logo.jpg" alt="Logo da Barbearia Dom da Arte"></span>
    <h1>Agende seu horário em poucos cliques</h1>
    <div class="abertura-botoes">
      <a class="botao" href="agendar.php">Agendar horário</a>
      <a class="botao botao-contorno" href="consultar.php">Consultar ou cancelar</a>
    </div>
  </section>

  <section id="servicos" class="secao secao-escura">
    <p class="etiqueta">Serviços</p>
    <h2>O que fazemos</h2>
    <div class="servicos-lista">
      <?php foreach ($servicos as $s): ?>
        <article class="servico">
          <span class="foto-quadro">
            <?php if (!empty($s['foto'])): ?>
              <img src="img/servicos/<?= htmlspecialchars($s['foto']) ?>" alt="<?= htmlspecialchars($s['nome']) ?>">
            <?php else: ?>foto<?php endif; ?>
          </span>
          <span class="servico-info">
            <span class="servico-nome"><?= htmlspecialchars($s['nome']) ?></span>
            <span class="servico-preco">R$ <?= number_format($s['preco'], 2, ',', '.') ?></span>
          </span>
          <a class="botao-mini" href="agendar.php">Agendar</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="barbeiros" class="secao">
    <p class="etiqueta">Equipe</p>
    <h2>Nossos barbeiros</h2>
    <div class="barbeiros-grade">
      <?php foreach ($barbeiros as $b): ?>
        <article class="barbeiro">
          <span class="foto-redonda">
            <?php if (!empty($b['foto'])): ?>
              <img src="img/barbeiros/<?= htmlspecialchars($b['foto']) ?>" alt="<?= htmlspecialchars($b['nome']) ?>">
            <?php else: ?>foto<?php endif; ?>
          </span>
          <span class="barbeiro-nome"><?= htmlspecialchars($b['nome']) ?></span>
          <a class="botao-mini" href="agendar.php">Agendar com <?= htmlspecialchars(strtok($b['nome'], ' ')) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="avaliacoes" class="secao secao-escura">
    <p class="etiqueta">Avaliações</p>
    <h2>Quem já passou por aqui</h2>
    <div class="avaliacoes-grade">
      <?php for ($i = 0; $i < 3; $i++): ?>
        <article class="avaliacao">
          <span class="estrelas" aria-label="5 estrelas">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
          <p>[Avaliação do Google]</p>
          <span class="avaliacao-autor">[Nome do cliente]</span>
        </article>
      <?php endfor; ?>
    </div>
    <a class="botao botao-contorno botao-auto" href="#">Ver todas no Google</a>
  </section>

  <section id="instagram" class="secao">
    <p class="etiqueta">Instagram</p>
    <h2>Acompanhe o nosso trabalho</h2>
    <div class="insta-grade">
      <?php for ($i = 0; $i < 6; $i++): ?>
        <span class="insta-quadro">foto</span>
      <?php endfor; ?>
    </div>
    <a class="botao botao-contorno botao-auto" href="#">Seguir no Instagram</a>
  </section>

  <section id="local" class="secao secao-escura">
    <p class="etiqueta">Localização</p>
    <h2>Onde estamos</h2>
    <div class="local-grade">
      <div class="local-cartao">
        <p><b>[Endereço da barbearia]</b></p>
        <p>Segunda a sábado, das [horário] às [horário]</p>
        <a class="botao botao-contorno" href="#">Como chegar</a>
      </div>
      <div class="mapa-quadro">mapa</div>
    </div>
  </section>

  <footer id="consultar" class="rodape">
    <a href="consultar.php">Consultar ou cancelar horário</a>
    <a href="#instagram">Instagram</a>
    <a href="admin/">Área do barbeiro</a>
    <span>&copy; Barbearia Dom da Arte</span>
  </footer>

  <div class="barra-fixa">
    <a class="botao" href="agendar.php">Agendar horário</a>
  </div>

<?php require __DIR__ . '/partes/fim.php'; ?>