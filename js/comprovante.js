// Botão "Baixar comprovante": transforma o bloco #comprovante em imagem PNG e baixa.
(function () {
  var botao = document.getElementById('baixar');
  var bloco = document.getElementById('comprovante');
  var erro = document.getElementById('erro-baixar');

  if (!botao || !bloco) {
    return;
  }

  botao.addEventListener('click', function () {
    erro.hidden = true;

    if (typeof html2canvas === 'undefined') {
      erro.hidden = false;
      return;
    }

    botao.disabled = true;
    var textoOriginal = botao.textContent;
    botao.textContent = 'Gerando imagem...';

    html2canvas(bloco, { backgroundColor: '#0C0B0A', scale: 2 })
      .then(function (canvas) {
        var link = document.createElement('a');
        link.download = (bloco.dataset.arquivo || 'comprovante') + '.png';
        link.href = canvas.toDataURL('image/png');
        document.body.appendChild(link);
        link.click();
        link.remove();
      })
      .catch(function () {
        erro.hidden = false;
      })
      .then(function () {
        botao.disabled = false;
        botao.textContent = textoOriginal;
      });
  });
})();