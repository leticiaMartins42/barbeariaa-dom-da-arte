// Atualiza o total e a duração quando o cliente troca de serviço
const opcoes = document.querySelectorAll('input[name="servico_id"]');

function atualizar() {
  const escolhido = document.querySelector('input[name="servico_id"]:checked');
  if (!escolhido) return;
  const preco = Number(escolhido.dataset.preco).toFixed(2).replace('.', ',');
  document.getElementById('total').textContent = 'R$ ' + preco;
  document.getElementById('duracao').textContent = escolhido.dataset.duracao + ' min';
}

opcoes.forEach(function (o) { o.addEventListener('change', atualizar); });
atualizar();