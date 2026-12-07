const btnMenu = document.getElementById('btnMenu');
const menu = document.getElementById('menu');
if (btnMenu && menu) {
    btnMenu.addEventListener('click', function () {
        menu.classList.toggle('aberto');
    });
}

document.querySelectorAll('[data-filtro]').forEach(function (botao) {
    botao.addEventListener('click', function () {
        const filtro = botao.dataset.filtro;
        document.querySelectorAll('[data-filtro]').forEach(b => b.classList.remove('ativo'));
        botao.classList.add('ativo');
        document.querySelectorAll('[data-categoria]').forEach(function (item) {
            item.style.display = (filtro === 'todos' || item.dataset.categoria === filtro) ? '' : 'none';
        });
    });
});

document.querySelectorAll('.flip').forEach(function (cartao) {
    cartao.addEventListener('click', function () {
        cartao.classList.toggle('virado');
    });
});

document.querySelectorAll('input[type="tel"]').forEach(function (campo) {
    campo.addEventListener('input', function () {
        let v = campo.value.replace(/\D/g, '').slice(0, 11);
        if (v.length > 6) v = '(' + v.slice(0, 2) + ') ' + v.slice(2, 7) + '-' + v.slice(7);
        else if (v.length > 2) v = '(' + v.slice(0, 2) + ') ' + v.slice(2);
        campo.value = v;
    });
});

document.querySelectorAll('.confirmar').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        if (!confirm('Tem certeza que deseja excluir?')) {
            evento.preventDefault();
        }
    });
});
