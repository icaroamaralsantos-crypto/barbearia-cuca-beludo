
const formulario = document.getElementById('formContato');
const resposta = document.getElementById('respostaFormulario');

formulario.addEventListener('submit', function(event) {
    event.preventDefault();

    resposta.textContent =
        'Mensagem registrada para demonstração. Obrigado pelo contato!';

    formulario.reset();
});
