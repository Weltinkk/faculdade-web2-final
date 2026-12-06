// Pede confirmação antes de excluir alguma coisa
var formsExcluir = document.querySelectorAll('form[data-confirmar]');

formsExcluir.forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        if (!confirm(form.dataset.confirmar)) {
            evento.preventDefault();
        }
    });
});

// Filtro de categoria na listagem de produtos: envia o form assim que muda a opção
var filtro = document.getElementById('filtro-categoria');

if (filtro) {
    filtro.addEventListener('change', function () {
        filtro.form.submit();
    });
}

// Confere se as duas senhas são iguais antes de enviar o cadastro
var formRegistro = document.getElementById('form-registro');

if (formRegistro) {
    formRegistro.addEventListener('submit', function (evento) {
        var senha = document.getElementById('senha').value;
        var confirmacao = document.getElementById('senha_confirmacao').value;

        if (senha !== confirmacao) {
            evento.preventDefault();
            alert('As senhas não conferem.');
        }
    });
}
