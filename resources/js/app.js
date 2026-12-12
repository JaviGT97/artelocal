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

const cabecera = document.querySelector('[data-cabecera]');

if (cabecera) {
    const actualizarCabecera = () => {
        cabecera.classList.toggle('cabecera-con-sombra', window.scrollY > 8);
    };

    actualizarCabecera();
    window.addEventListener('scroll', actualizarCabecera, { passive: true });
}

const elementosRevelables = document.querySelectorAll('[data-revelar]');
const movimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (elementosRevelables.length > 0 && !movimientoReducido && 'IntersectionObserver' in window) {
    const observador = new IntersectionObserver(
        (entradas) => {
            entradas.forEach((entrada) => {
                if (entrada.isIntersecting) {
                    entrada.target.classList.add('revelado-visible');
                    observador.unobserve(entrada.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
    );

    elementosRevelables.forEach((elemento, indice) => {
        elemento.classList.add('revelado');
        elemento.style.transitionDelay = `${(indice % 3) * 80}ms`;
        observador.observe(elemento);
    });
}

const bannerCookies = document.querySelector('[data-banner-cookies]');

if (bannerCookies) {
    const eleccionGuardada = document.cookie
        .split('; ')
        .find((fila) => fila.startsWith('eleccion_cookies='));

    const guardarEleccion = (eleccion) => {
        const caducidad = new Date(Date.now() + 180 * 24 * 60 * 60 * 1000).toUTCString();
        document.cookie = `eleccion_cookies=${eleccion}; expires=${caducidad}; path=/; SameSite=Lax`;
        bannerCookies.classList.add('hidden');
    };

    if (!eleccionGuardada) {
        bannerCookies.classList.remove('hidden');
    }

    bannerCookies
        .querySelector('[data-aceptar-cookies]')
        .addEventListener('click', () => guardarEleccion('aceptadas'));
    bannerCookies
        .querySelector('[data-rechazar-cookies]')
        .addEventListener('click', () => guardarEleccion('rechazadas'));
}
