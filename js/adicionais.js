// Soma o serviço principal com os adicionais marcados
const barra = document.querySelector('.rodape-acao');
const caixas = document.querySelectorAll('input[name="adicionais[]"]');

function atualizar() {
  let preco = Number(barra.dataset.basePreco);
  let duracao = Number(barra.dataset.baseDuracao);

  caixas.forEach(function (c) {
    if (c.checked) {
      preco += Number(c.dataset.preco);
      duracao += Number(c.dataset.duracao);
    }
  });

  document.getElementById('total').textContent = 'R$ ' + preco.toFixed(2).replace('.', ',');
  document.getElementById('duracao').textContent = duracao + ' min';
}

caixas.forEach(function (c) { c.addEventListener('change', atualizar); });
atualizar();