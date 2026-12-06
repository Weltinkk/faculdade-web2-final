// Pede confirmação antes de excluir alguma coisa
var formsExcluir = document.querySelectorAll('form[data-confirmar]');

formsExcluir.forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        if (!confirm(form.dataset.confirmar)) {
            evento.preventDefault();
        }
    });
});

// Filtros das listagens: envia o form assim que muda a opção
var camposFiltro = document.querySelectorAll('[data-autoenviar]');

camposFiltro.forEach(function (campo) {
    campo.addEventListener('change', function () {
        campo.form.submit();
    });
});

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

// Na saída, a quantidade não pode passar do saldo do produto escolhido.
// O PHP valida de novo, isso aqui é só para avisar antes de enviar.
var formMovimentacao = document.getElementById('form-movimentacao');

if (formMovimentacao) {
    var produto = document.getElementById('produto');
    var tipo = document.getElementById('tipo');
    var quantidade = document.getElementById('quantidade');

    function atualizarLimite() {
        var opcao = produto.options[produto.selectedIndex];

        if (tipo.value === 'SAIDA' && opcao && opcao.dataset.saldo) {
            quantidade.max = opcao.dataset.saldo;
        } else {
            quantidade.removeAttribute('max');
        }
    }

    produto.addEventListener('change', atualizarLimite);
    tipo.addEventListener('change', atualizarLimite);
    atualizarLimite();
}
