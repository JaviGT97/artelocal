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

const panelMapa = document.querySelector('[data-panel-mapa]');

if (panelMapa) {
    const camposDireccion = {
        nombre: document.getElementById('nombre_completo'),
        calle: document.getElementById('calle'),
        numero: document.getElementById('numero'),
        piso: document.getElementById('piso'),
        codigoPostal: document.getElementById('codigo_postal'),
        localidad: document.getElementById('localidad'),
        provincia: document.getElementById('provincia'),
        telefono: document.getElementById('telefono'),
    };
    const resumenDireccion = panelMapa.querySelector('[data-resumen-direccion]');
    const textoProgreso = panelMapa.querySelector('[data-texto-progreso]');
    const barraProgreso = panelMapa.querySelector('[data-barra-progreso]');
    const contenedorProgreso = panelMapa.querySelector('[data-contenedor-progreso]');
    const consentimientoMapa = panelMapa.querySelector('[data-consentimiento-mapa]');
    const contenedorMapa = panelMapa.querySelector('[data-contenedor-mapa]');
    const botonMostrarMapa = panelMapa.querySelector('[data-mostrar-mapa]');
    const botonUbicacion = panelMapa.querySelector('[data-usar-ubicacion]');
    const textoUbicacion = panelMapa.querySelector('[data-texto-ubicacion]');
    const enlaceAbrirMapa = panelMapa.querySelector('[data-abrir-mapa]');
    const estadoMapa = panelMapa.querySelector('[data-estado-mapa]');
    const camposObligatorios = [
        camposDireccion.nombre,
        camposDireccion.calle,
        camposDireccion.numero,
        camposDireccion.codigoPostal,
        camposDireccion.localidad,
        camposDireccion.provincia,
        camposDireccion.telefono,
    ].filter(Boolean);
    let mapaVisible = false;
    let coordenadasUbicacion = null;
    let consultaActual = '';
    let temporizadorMapa = null;

    const valorCampo = (campo) => campo?.value.trim() ?? '';

    const direccionEscrita = () => {
        const calleCompleta = [valorCampo(camposDireccion.calle), valorCampo(camposDireccion.numero)].filter(Boolean).join(' ');
        const localidadCompleta = [valorCampo(camposDireccion.codigoPostal), valorCampo(camposDireccion.localidad)].filter(Boolean).join(' ');
        const provincia = valorCampo(camposDireccion.provincia);

        return [calleCompleta, localidadCompleta, provincia, 'España'].filter(Boolean).join(', ');
    };

    const hayDireccionBuscable = () => Boolean(
        valorCampo(camposDireccion.calle)
        || valorCampo(camposDireccion.codigoPostal)
        || valorCampo(camposDireccion.localidad),
    );

    const consultaPreparada = () => {
        if (coordenadasUbicacion) {
            return `${coordenadasUbicacion.latitud},${coordenadasUbicacion.longitud}`;
        }

        return hayDireccionBuscable() ? direccionEscrita() : '';
    };

    const actualizarEstado = (mensaje) => {
        estadoMapa.textContent = mensaje;
    };

    const actualizarIndicador = (nombre, completado) => {
        const indicador = panelMapa.querySelector(`[data-indicador="${nombre}"]`);
        const marca = indicador?.querySelector('[data-marca-indicador]');

        if (!indicador || !marca) {
            return;
        }

        marca.textContent = completado ? '✓' : '○';
        indicador.classList.toggle('border-oliva/30', completado);
        indicador.classList.toggle('bg-oliva-suave', completado);
        indicador.classList.toggle('text-oliva-oscuro', completado);
        indicador.classList.toggle('border-arena', !completado);
        indicador.classList.toggle('bg-white', !completado);
        indicador.classList.toggle('text-tinta/60', !completado);
    };

    const actualizarResumen = () => {
        const calleCompleta = [valorCampo(camposDireccion.calle), valorCampo(camposDireccion.numero)].filter(Boolean).join(' ');
        const piso = valorCampo(camposDireccion.piso);
        const localidadCompleta = [valorCampo(camposDireccion.codigoPostal), valorCampo(camposDireccion.localidad)].filter(Boolean).join(' ');
        const provincia = valorCampo(camposDireccion.provincia);
        const partes = [
            [calleCompleta, piso].filter(Boolean).join(', '),
            localidadCompleta,
            provincia ? `(${provincia})` : '',
        ].filter(Boolean);
        const completados = camposObligatorios.filter((campo) => valorCampo(campo)).length;
        const porcentaje = camposObligatorios.length ? Math.round((completados / camposObligatorios.length) * 100) : 0;

        resumenDireccion.textContent = partes.length
            ? partes.join(' · ')
            : 'Escribe la calle y la localidad para preparar la vista previa.';
        textoProgreso.textContent = `${completados} de ${camposObligatorios.length} campos`;
        barraProgreso.style.width = `${porcentaje}%`;
        contenedorProgreso.setAttribute('aria-valuenow', String(completados));
        actualizarIndicador('direccion', Boolean(valorCampo(camposDireccion.calle) && valorCampo(camposDireccion.numero)));
        actualizarIndicador('localidad', Boolean(valorCampo(camposDireccion.codigoPostal) && valorCampo(camposDireccion.localidad) && provincia));
        actualizarIndicador('contacto', Boolean(valorCampo(camposDireccion.nombre) && valorCampo(camposDireccion.telefono)));

        const consulta = consultaPreparada();
        enlaceAbrirMapa.href = consulta
            ? `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(consulta)}`
            : 'https://www.google.com/maps';
    };

    const cargarMapa = (consulta) => {
        const acercamiento = coordenadasUbicacion ? 17 : 16;
        let marcoMapa = contenedorMapa.querySelector('iframe');

        if (!marcoMapa) {
            marcoMapa = document.createElement('iframe');
            marcoMapa.title = 'Mapa de Google Maps con la dirección de entrega';
            marcoMapa.className = 'h-full min-h-[23rem] w-full border-0';
            marcoMapa.loading = 'lazy';
            marcoMapa.referrerPolicy = 'no-referrer-when-downgrade';
            marcoMapa.allowFullscreen = true;
            contenedorMapa.appendChild(marcoMapa);
        }

        marcoMapa.src = `https://www.google.com/maps?q=${encodeURIComponent(consulta)}&z=${acercamiento}&output=embed`;
        consultaActual = consulta;
    };

    const mostrarMapa = () => {
        const consulta = consultaPreparada();

        if (!consulta) {
            actualizarEstado('Escribe al menos la calle, el código postal o la localidad y vuelve a pulsar «Mostrar mapa».');
            camposDireccion.calle?.focus();
            return;
        }

        mapaVisible = true;
        consentimientoMapa.classList.add('hidden');
        contenedorMapa.classList.remove('hidden');
        botonMostrarMapa.setAttribute('aria-expanded', 'true');
        botonOcultarMapa.classList.remove('hidden');
        cargarMapa(consulta);
        actualizarEstado(coordenadasUbicacion
            ? 'Mapa centrado en tu ubicación. Revisa los campos antes de guardar.'
            : 'Mapa cargado. Seguirá la dirección que escribas, con una pequeña espera entre cambios.');
    };

    const ocultarMapa = () => {
        mapaVisible = false;
        contenedorMapa.replaceChildren();
        contenedorMapa.classList.add('hidden');
        consentimientoMapa.classList.remove('hidden');
        botonMostrarMapa.setAttribute('aria-expanded', 'false');
        botonOcultarMapa.classList.add('hidden');
        consultaActual = '';
        actualizarEstado('Mapa oculto. El contenido de Google se ha retirado de la página.');
    };

    const programarActualizacionMapa = () => {
        actualizarResumen();

        if (!mapaVisible) {
            return;
        }

        window.clearTimeout(temporizadorMapa);
        temporizadorMapa = window.setTimeout(() => {
            const consulta = consultaPreparada();

            if (consulta && consulta !== consultaActual) {
                cargarMapa(consulta);
                actualizarEstado('Mapa actualizado con la dirección escrita.');
            }
        }, 750);
    };

    const asignarValor = (campo, valor) => {
        if (campo && valor) {
            campo.value = valor;
            return true;
        }

        return false;
    };

    const rellenarDesdeUbicacion = async (latitud, longitud) => {
        const parametros = new URLSearchParams({
            format: 'jsonv2',
            lat: String(latitud),
            lon: String(longitud),
            zoom: '18',
            addressdetails: '1',
            'accept-language': 'es',
        });
        const respuesta = await fetch(`https://nominatim.openstreetmap.org/reverse?${parametros.toString()}`, {
            headers: { Accept: 'application/json' },
        });

        if (!respuesta.ok) {
            throw new Error('geocodificacion-no-disponible');
        }

        const datos = await respuesta.json();
        const direccion = datos.address ?? {};
        const resultados = [
            asignarValor(camposDireccion.calle, direccion.road ?? direccion.pedestrian ?? direccion.footway ?? direccion.path ?? ''),
            asignarValor(camposDireccion.numero, direccion.house_number ?? ''),
            asignarValor(camposDireccion.codigoPostal, direccion.postcode ?? ''),
            asignarValor(camposDireccion.localidad, direccion.city ?? direccion.town ?? direccion.village ?? direccion.municipality ?? direccion.hamlet ?? ''),
            asignarValor(camposDireccion.provincia, direccion.province ?? direccion.county ?? direccion.state_district ?? direccion.state ?? ''),
        ];

        actualizarResumen();

        return resultados.some(Boolean);
    };

    const terminarBusquedaUbicacion = () => {
        botonUbicacion.disabled = false;
        textoUbicacion.textContent = 'Usar mi ubicación';
    };

    const usarUbicacion = () => {
        if (!navigator.geolocation) {
            actualizarEstado('Tu navegador no permite obtener la ubicación. Puedes escribir la dirección a mano.');
            return;
        }

        botonUbicacion.disabled = true;
        textoUbicacion.textContent = 'Buscando tu ubicación…';
        actualizarEstado('Esperando el permiso de tu navegador para obtener tu ubicación.');

        navigator.geolocation.getCurrentPosition(
            async (posicion) => {
                coordenadasUbicacion = {
                    latitud: posicion.coords.latitude,
                    longitud: posicion.coords.longitude,
                };
                actualizarResumen();

                if (mapaVisible) {
                    cargarMapa(consultaPreparada());
                }

                try {
                    const haRellenado = await rellenarDesdeUbicacion(coordenadasUbicacion.latitud, coordenadasUbicacion.longitud);

                    if (mapaVisible) {
                        actualizarEstado(haRellenado
                            ? 'Ubicación encontrada y campos rellenados. Revisa la calle, el número y el código postal antes de guardar.'
                            : 'Mapa centrado en tu ubicación. No hemos podido rellenar los campos, complétalos a mano.');
                    } else {
                        actualizarEstado(haRellenado
                            ? 'Ubicación encontrada y campos rellenados. Pulsa «Mostrar mapa» cuando quieras verla en Google Maps.'
                            : 'Ubicación preparada. Pulsa «Mostrar mapa» para verla y completa los campos a mano.');
                    }
                } catch {
                    actualizarResumen();
                    actualizarEstado(mapaVisible
                        ? 'Mapa centrado en tu ubicación. No hemos podido rellenar los campos, complétalos a mano.'
                        : 'Ubicación preparada. Pulsa «Mostrar mapa» para verla y completa los campos a mano.');
                } finally {
                    terminarBusquedaUbicacion();
                }
            },
            (error) => {
                terminarBusquedaUbicacion();

                if (error.code === error.PERMISSION_DENIED) {
                    actualizarEstado('Has denegado el permiso de ubicación. No pasa nada: escribe la dirección a mano.');
                } else if (error.code === error.TIMEOUT) {
                    actualizarEstado('La ubicación ha tardado demasiado. Inténtalo otra vez o escribe la dirección a mano.');
                } else {
                    actualizarEstado('No hemos podido obtener tu ubicación. Puedes escribir la dirección a mano.');
                }
            },
            {
                enableHighAccuracy: false,
                timeout: 10000,
                maximumAge: 60000,
            },
        );
    };

    Object.values(camposDireccion).forEach((campo) => {
        campo?.addEventListener('input', () => {
            coordenadasUbicacion = null;
            programarActualizacionMapa();
        });
    });
    botonMostrarMapa.addEventListener('click', mostrarMapa);
    botonUbicacion.addEventListener('click', usarUbicacion);
    actualizarResumen();

    const botonOcultarMapa = document.createElement('button');
    botonOcultarMapa.type = 'button';
    botonOcultarMapa.className = 'mt-3 hidden inline-flex min-h-11 items-center justify-center rounded-full px-4 py-2 text-sm font-semibold text-tinta/65 underline decoration-arena underline-offset-4 transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota';
    botonOcultarMapa.textContent = 'Ocultar mapa y retirar Google';
    botonOcultarMapa.addEventListener('click', ocultarMapa);
    estadoMapa.before(botonOcultarMapa);
}
