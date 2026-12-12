import './bootstrap';
import { createApp } from 'vue';

const aplicacion = createApp({});

aplicacion.mount('#app');

const botonMenu = document.querySelector('[data-boton-menu]');
const panelMenu = document.getElementById('menu-movil');

if (botonMenu && panelMenu) {
    const cerrarMenu = () => {
        panelMenu.classList.add('hidden');
        botonMenu.setAttribute('aria-expanded', 'false');
        botonMenu.setAttribute('aria-label', 'Abrir menú');
    };

    const alternarMenu = () => {
        const estaAbierto = botonMenu.getAttribute('aria-expanded') === 'true';

        if (estaAbierto) {
            cerrarMenu();
            return;
        }

        panelMenu.classList.remove('hidden');
        botonMenu.setAttribute('aria-expanded', 'true');
        botonMenu.setAttribute('aria-label', 'Cerrar menú');
    };

    botonMenu.addEventListener('click', alternarMenu);
    panelMenu.querySelectorAll('a').forEach((enlace) => enlace.addEventListener('click', cerrarMenu));
    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape') {
            cerrarMenu();
        }
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            cerrarMenu();
        }
    });
}
