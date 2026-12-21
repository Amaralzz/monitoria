// Bootstrap (menus, alertas, modais) e AdminLTE (menu lateral que abre e fecha).
import * as bootstrap from 'bootstrap';
import 'admin-lte';

window.bootstrap = bootstrap;

// Confirmação antes de enviar formulários marcados com data-confirmar="mensagem".
// O texto fica num atributo (escapado pelo Blade), e não misturado ao código JS.
document.addEventListener('submit', (evento) => {
    const mensagem = evento.target.dataset?.confirmar;

    if (mensagem && !window.confirm(mensagem)) {
        evento.preventDefault();
    }
});
