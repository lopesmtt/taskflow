// Localiza o botão e o menu lateral
const botaoMenu = document.getElementById('menu-toggle');
const menuLateral = document.getElementById('sidebar');

// Verifica se os elementos existem
if (botaoMenu && menuLateral) {

    botaoMenu.addEventListener('click', function () {

        // Abre ou fecha o menu
        menuLateral.classList.toggle('active');

        // Verifica se o menu está aberto
        const menuAberto = menuLateral.classList.contains('active');

        // Atualiza o estado do botão
        botaoMenu.setAttribute('aria-expanded', menuAberto);

    });

const linksMenu = menuLateral.querySelectorAll('nav a');

linksMenu.forEach(function (link) {
    link.addEventListener('click', function () {
        if (window.matchMedia('(max-width: 768px)').matches) {
            menuLateral.classList.remove('active');
            botaoMenu.setAttribute('aria-expanded', 'false');
        }
    });
});

}
const botaoFechar = document.getElementById('close-menu');

if (botaoFechar && menuLateral) {
    botaoFechar.addEventListener('click', function () {
        menuLateral.classList.remove('active');
        botaoMenu.setAttribute('aria-expanded', 'false');
    });
}
// Localiza o formulário de cadastro
const formularioTarefa = document.getElementById('form-tarefa');

// Localiza o campo do título
const campoTitulo = document.getElementById('titulo');

// Verifica se os elementos existem
if (formularioTarefa && campoTitulo) {

    formularioTarefa.addEventListener('submit', function (evento) {

        const titulo = campoTitulo.value.trim();

       if (titulo === '') {
    evento.preventDefault();

    alert('Digite um nome válido para a tarefa.');

    campoTitulo.focus();

} else {

    // Localiza o botão de envio
    const botaoEnviar = formularioTarefa.querySelector('button[type="submit"]');

    // Desativa o botão durante o envio
    if (botaoEnviar) {
        botaoEnviar.disabled = true;
        botaoEnviar.textContent = 'Enviando...';

        console.log('Botão desativado durante o envio!');
    }
}
        // Localiza o botão de envio
const botaoEnviar = formularioTarefa.querySelector('button[type="submit"]');

// Desativa o botão durante o envio
if (botaoEnviar) {
    botaoEnviar.disabled = true;
    botaoEnviar.textContent = 'Enviando...';
}
    });

}
