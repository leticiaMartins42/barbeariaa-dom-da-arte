// Aviso flutuante "tem certeza?" antes de cancelar.
(function () {
  var modal = document.getElementById('confirmar-cancelamento');
  var textoQuando = document.getElementById('modal-quando');
  var botaoVoltar = document.getElementById('modal-voltar');
  var botaoConfirmar = document.getElementById('modal-confirmar');
  var formulario = null; // o formulário que o cliente clicou

  document.querySelectorAll('.form-cancelar').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
      evento.preventDefault();

      // Navegador muito antigo, sem <dialog>: usa a pergunta simples
      if (!modal || typeof modal.showModal !== 'function') {
        if (confirm('Cancelar este horário?')) {
          form.submit();
        }
        return;
      }

      formulario = form;
      textoQuando.textContent = form.dataset.quando;
      botaoConfirmar.disabled = false;
      modal.showModal();
    });
  });

  if (!modal) {
    return;
  }

  botaoVoltar.addEventListener('click', function () {
    modal.close();
  });

  botaoConfirmar.addEventListener('click', function () {
    if (formulario) {
      botaoConfirmar.disabled = true; // evita clicar duas vezes
      formulario.submit();
    }
  });

  // Clicar fora da caixinha também fecha
  modal.addEventListener('click', function (evento) {
    if (evento.target === modal) {
      modal.close();
    }
  });
})();