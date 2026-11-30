// Formata o telefone enquanto o cliente digita: (11) 91234-5678
const campoTelefone = document.getElementById('telefone');

function formatar(texto) {
  let n = texto.replace(/\D/g, '').slice(0, 11);
  if (n.length > 6) {
    const meio = n.length === 11 ? 7 : 6;
    return '(' + n.slice(0, 2) + ') ' + n.slice(2, meio) + '-' + n.slice(meio);
  }
  if (n.length > 2) return '(' + n.slice(0, 2) + ') ' + n.slice(2);
  if (n.length > 0) return '(' + n;
  return '';
}

campoTelefone.addEventListener('input', function () {
  campoTelefone.value = formatar(campoTelefone.value);
});