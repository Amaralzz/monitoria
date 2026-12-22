// Bootstrap (menus, alertas, modais) e AdminLTE (menu lateral que abre e fecha).
import * as bootstrap from 'bootstrap';
import 'admin-lte';
import flatpickr from 'flatpickr';
import { Portuguese } from 'flatpickr/dist/esm/l10n/pt.js';

window.bootstrap = bootstrap;

// Confirmação antes de enviar formulários marcados com data-confirmar="mensagem".
// O texto fica num atributo (escapado pelo Blade), e não misturado ao código JS.
document.addEventListener('submit', (evento) => {
    const mensagem = evento.target.dataset?.confirmar;

    if (mensagem && !window.confirm(mensagem)) {
        evento.preventDefault();
    }
});

// Calendário em português para os campos marcados com data-data-hora.
// O texto continua no formato dd/mm/aaaa hh:mm, que é o que o servidor valida.
// Sem JavaScript, o campo segue funcionando: a pessoa digita a data.
document.querySelectorAll('[data-data-hora]').forEach((campo) => {
    flatpickr(campo, {
        locale: Portuguese,
        enableTime: true,
        time_24hr: true,
        dateFormat: 'd/m/Y H:i',
        allowInput: true, // permite digitar, além de clicar
    });
});
