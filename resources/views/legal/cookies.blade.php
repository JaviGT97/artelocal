<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Política de cookies de ArteLocal: cookies técnicas necesarias y Google Maps solo tras tu clic, sin publicidad ni analítica activa.">
    <title>Política de cookies — ArteLocal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col overflow-x-clip bg-white font-texto text-tinta antialiased">
    <div id="app"></div>

    <header data-cabecera class="cabecera-principal sticky top-0 z-40 border-b border-arena/80 bg-white/80 shadow-[0_1px_12px_rgb(34_28_21/0.04)] backdrop-blur-xl">
        <div class="mx-auto flex max-w-[90rem] items-center justify-between gap-4 px-4 py-3.5 sm:px-8 lg:px-10">
            <a href="/" class="group flex shrink-0 items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="ArteLocal, ir al inicio">
                <span class="flex h-10 w-10 items-center justify-center rounded-t-full rounded-b-xl bg-gradient-to-b from-terracota-claro to-terracota font-titulares text-xl font-bold text-white shadow-md shadow-terracota/30 transition duration-300 group-hover:-rotate-3 group-hover:scale-105" aria-hidden="true">A</span>
                <span class="font-titulares text-xl font-bold tracking-tight sm:text-2xl">Arte<span class="text-terracota">Local</span></span>
            </a>
            <nav class="hidden items-center gap-6 text-sm font-medium lg:flex xl:gap-10" aria-label="Navegación principal">
                <a href="/" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Inicio</a>
                @guest
                <a href="/#categorias" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Categorías</a>
                @endguest
                <a href="{{ route('catalogo.index') }}" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Catálogo</a>
                <a href="{{ route('tiendas.index') }}" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Tiendas</a>
                @guest
                <a href="/#artesanos" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Para artesanos</a>
                @endguest
                @guest
                <a href="/#planes" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Planes</a>
                @endguest
            </nav>
            <div class="flex items-center gap-2 sm:gap-3">
                @if (auth()->guest() || auth()->user()->esCliente())
                <a href="{{ route('carrito.index') }}" class="hidden min-h-11 items-center whitespace-nowrap rounded-full px-3 py-2.5 sm:inline-flex text-sm font-semibold text-tinta/80 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Carrito
                    @if (array_sum(session('carrito', [])) > 0)
                        <span class="ml-1.5 inline-flex min-w-6 items-center justify-center rounded-full bg-gradient-to-br from-terracota-claro to-terracota px-1.5 py-0.5 text-xs font-bold text-white shadow-sm ring-2 ring-white">{{ array_sum(session('carrito', [])) }}</span>
                    @endif
                </a>
                @endif
                @guest
                    <a href="{{ route('acceso') }}" class="hidden min-h-11 items-center whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:bg-crema hover:text-terracota sm:inline-flex focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Acceder</a>
                    <a href="{{ route('registro') }}" class="hidden whitespace-nowrap rounded-full boton-principal px-5 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:inline-flex sm:min-h-11 sm:items-center">Registrarse</a>
                @endguest
                @auth
                    <a href="{{ route('cuenta') }}" class="hidden min-h-11 items-center whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:bg-crema hover:text-terracota sm:inline-flex focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Mi cuenta</a>
                    @if (auth()->user()?->esAdministrador())
                        <a href="{{ route('administracion.resumen') }}" class="hidden min-h-11 items-center whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:bg-crema hover:text-terracota sm:inline-flex focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Administración</a>
                    @endif
                    @if (auth()->user()?->esArtesano() || auth()->user()?->tienda)
                        <a href="{{ route('mi-tienda.resumen') }}" class="hidden min-h-11 items-center whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:bg-crema hover:text-terracota sm:inline-flex focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Mi tienda</a>
                    @endif
                    <form method="POST" action="{{ route('salir') }}">
                        @csrf
                        <button type="submit" class="hidden min-h-11 items-center whitespace-nowrap boton-secundario rounded-full border-2 border-oliva bg-white px-4 py-2 text-sm sm:inline-flex font-semibold text-oliva transition hover:-translate-y-px hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva sm:px-5">Salir</button>
                    </form>
                @endauth
                <button type="button" data-boton-menu class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-arena bg-white text-tinta transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota lg:hidden" aria-expanded="false" aria-controls="menu-movil" aria-label="Abrir menú">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
        <nav id="menu-movil" class="hidden border-t border-arena/80 bg-white/95 px-4 py-4 shadow-lg shadow-terracota/10 backdrop-blur-xl sm:px-8 lg:hidden" aria-label="Navegación móvil">
            <div class="mx-auto flex max-w-[90rem] flex-col gap-1">
                <a href="/" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Inicio</a>
                @guest
                <a href="/#categorias" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Categorías</a>
                @endguest
                <a href="{{ route('catalogo.index') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Catálogo</a>
                <a href="{{ route('tiendas.index') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Tiendas</a>
                @guest
                <a href="/#artesanos" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Para artesanos</a>
                @endguest
                @guest
                <a href="/#planes" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Planes</a>
                @endguest
                @if (auth()->guest() || auth()->user()->esCliente())
                <a href="{{ route('carrito.index') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Carrito
                    @if (array_sum(session('carrito', [])) > 0)
                        <span class="ml-2 inline-flex min-w-6 items-center justify-center rounded-full bg-gradient-to-br from-terracota-claro to-terracota px-1.5 py-0.5 text-xs font-bold text-white shadow-sm ring-2 ring-white">{{ array_sum(session('carrito', [])) }}</span>
                    @endif
                </a>
                @endif
                @guest
                    <a href="{{ route('acceso') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Acceder</a>
                    <a href="{{ route('registro') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Registrarse</a>
                @endguest
                @auth
                    <a href="{{ route('cuenta') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Mi cuenta</a>
                    @if (auth()->user()?->esAdministrador())
                        <a href="{{ route('administracion.resumen') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Administración</a>
                    @endif
                    @if (auth()->user()?->esArtesano() || auth()->user()?->tienda)
                        <a href="{{ route('mi-tienda.resumen') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Mi tienda</a>
                    @endif
                    <form method="POST" action="{{ route('salir') }}">
                        @csrf
                        <button type="submit" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota w-full text-left">Salir</button>
                    </form>
                @endauth
            </div>
        </nav>
    </header>

    <main class="relative flex-1 overflow-hidden bg-gradient-to-b from-crema via-crema/70 to-white">
        <div class="patron-puntos absolute inset-y-0 right-0 hidden w-2/5 opacity-60 lg:block" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-[90rem] px-4 py-10 sm:px-8 sm:py-14 lg:px-10 lg:py-20">
            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                Información legal
            </p>
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Política de cookies</h1>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-tinta/70">ArteLocal usa las cookies imprescindibles para funcionar y solo carga Google Maps si tú lo pides. Aquí tienes el detalle, sin rodeos.</p>
            <p class="mt-5 inline-flex flex-wrap items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-tinta/70 ring-1 ring-arena">
                Última actualización: 12 de diciembre de 2026
                <span class="rounded-full bg-terracota-suave px-2.5 py-0.5 text-xs font-bold text-terracota-oscuro">Proyecto en construcción</span>
            </p>

            <div class="mt-10 grid items-start gap-8 lg:grid-cols-[19rem_1fr] lg:gap-12">
                <nav class="tarjeta-moderna rounded-3xl border border-arena bg-white p-4 shadow-sm lg:sticky lg:top-28" aria-label="Índice de esta página">
                    <p class="px-3 pt-2 text-sm font-bold tracking-widest text-terracota uppercase">En esta página</p>
                    <ul class="mt-3 space-y-1">
                            <li><a href="#que-son" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Qué son las cookies</a></li>
                            <li><a href="#cuales" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Cookies que usa ArteLocal</a></li>
                            <li><a href="#mapa" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Mapa y ubicación</a></li>
                            <li><a href="#sin-publicidad" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Sin publicidad ni analítica activa</a></li>
                            <li><a href="#gestion" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Cómo gestionarlas</a></li>
                            <li><a href="#actualizaciones" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Actualizaciones</a></li>
                    </ul>
                </nav>

                <article class="tarjeta-moderna space-y-10 rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-8 lg:p-10">
                    <section id="que-son" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Qué son las cookies</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Las cookies son pequeños archivos que una página guarda en tu navegador para recordar cosas entre visitas, como que has iniciado sesión o qué llevas en el carrito. No son programas y no pueden dañar tu dispositivo.</p>
                    </section>

                    <section id="cuales" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Cookies que usa ArteLocal</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Las cookies propias de ArteLocal son técnicas y necesarias para que la tienda funcione. No requieren consentimiento según la normativa, pero aun así te informamos y te dejamos elegir en el aviso que aparece al entrar. El mapa opcional de Google se explica aparte porque solo se carga tras tu clic.</p>                        <div class="mt-5 overflow-x-auto rounded-2xl border border-arena">
                            <table class="w-full min-w-[34rem] text-left text-sm">
                                <thead>
                                    <tr class="bg-crema text-tinta">
                                        <th scope="col" class="px-4 py-3 font-bold">Cookie</th>
                                        <th scope="col" class="px-4 py-3 font-bold">Para qué sirve</th>
                                        <th scope="col" class="px-4 py-3 font-bold">Duración aproximada</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-arena text-tinta/75">
                                    <tr>
                                        <td class="px-4 py-3 font-semibold text-tinta">Sesión de ArteLocal</td>
                                        <td class="px-4 py-3">Mantener tu sesión iniciada y guardar tu carrito.</td>
                                        <td class="px-4 py-3">La sesión, hasta unas 2 horas de inactividad.</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 font-semibold text-tinta">XSRF-TOKEN</td>
                                        <td class="px-4 py-3">Proteger los formularios frente a ataques CSRF.</td>
                                        <td class="px-4 py-3">La sesión.</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 font-semibold text-tinta">eleccion_cookies</td>
                                        <td class="px-4 py-3">Recordar si aceptaste o rechazaste este aviso para no repetirlo.</td>
                                        <td class="px-4 py-3">180 días.</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 font-semibold text-tinta">Google Maps (tercero, opcional)</td>
                                        <td class="px-4 py-3">Mostrar el mapa de una dirección. Solo se carga si pulsas «Mostrar mapa» y Google puede instalar sus propias cookies de terceros.</td>
                                        <td class="px-4 py-3">La que determine Google.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section id="mapa" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Mapa y ubicación</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">En las pantallas de añadir y editar una dirección, <strong>Google Maps no se carga al abrir la página</strong>. Primero ves una tarjeta propia y solo si pulsas «Mostrar mapa» se inserta el contenido de Google, que puede instalar cookies de terceros y recibir la dirección escrita o las coordenadas que quieras ver en el mapa. Puedes ocultar el mapa para retirar ese contenido de la página y guardar la dirección sin mostrarlo nunca.</p>
                        <p class="mt-4 leading-relaxed text-tinta/75">El botón «Usar mi ubicación» es opcional y pide permiso a tu navegador. Si lo concedes, tu ubicación se usa en tu navegador para centrar el mapa y tratar de rellenar los campos mediante OpenStreetMap; ArteLocal no la almacena ni la envía a su servidor. Si deniegas el permiso, puedes escribir la dirección a mano con normalidad.</p>
                    </section>

                    <section id="sin-publicidad" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Sin publicidad ni analítica activa</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">ArteLocal no usa cookies publicitarias, de seguimiento entre sitios ni de analítica en esta fase. Si en el futuro se activa alguna herramienta de medición, como Google Analytics, solo se cargará después de pedirte consentimiento expreso, con opción de rechazarla con la misma facilidad que aceptarla.</p>
                    </section>

                    <section id="gestion" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Cómo gestionarlas</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Puedes borrar o bloquear las cookies desde los ajustes de tu navegador, incluido el permiso de ubicación. Ten en cuenta que si bloqueas las cookies técnicas, no podrás iniciar sesión ni mantener el carrito, porque la tienda las necesita para reconocerte entre páginas. Bloquear las de terceros puede impedir que Google Maps se muestre, pero no impide guardar tu dirección.</p>
                    </section>

                    <section id="actualizaciones" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Actualizaciones</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Si cambian las cookies utilizadas, esta página se actualizará con la fecha correspondiente y, cuando la ley lo exija, se volverá a pedir tu consentimiento.</p>
                    </section>
                </article>
            </div>
        </div>
    </main>

    <footer class="bg-gradient-to-b from-tinta to-[#171310] text-white">
        <div class="mx-auto grid max-w-[90rem] gap-10 px-4 py-16 sm:px-8 md:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr] lg:gap-14 lg:px-10">
            <div>
                <a href="/" class="inline-flex items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave" aria-label="ArteLocal, ir al inicio">
                    <span class="flex h-10 w-10 items-center justify-center rounded-t-full rounded-b-xl bg-gradient-to-b from-terracota-claro to-terracota font-titulares shadow-md shadow-terracota/30 text-xl font-bold text-white" aria-hidden="true">A</span>
                    <span class="font-titulares text-2xl font-bold">Arte<span class="text-terracota-suave">Local</span></span>
                </a>
                <p class="mt-4 max-w-xs leading-relaxed text-white/70">Tienda en línea para artesanos y comercio de proximidad, nacida en Andalucía.</p>
                <p class="mt-5 text-sm font-medium text-white/50">Del taller a tu casa.</p>
            </div>
            <nav aria-label="Secciones de ArteLocal">
                <p class="font-titulares text-lg font-semibold">Explora</p>
                <ul class="mt-5 space-y-3 text-white/75">
                    <li><a href="/" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Inicio</a></li>
                    @guest
                    <li><a href="/#categorias" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Categorías</a></li>
                    @endguest
                    <li><a href="{{ route('catalogo.index') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Catálogo</a></li>
                    <li><a href="{{ route('tiendas.index') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Tiendas</a></li>
                    @guest
                    <li><a href="/#artesanos" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Para artesanos</a></li>
                    @endguest
                    @guest
                    <li><a href="/#planes" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Planes</a></li>
                    @endguest
                </ul>
            </nav>
            <nav aria-label="Tu cuenta en ArteLocal">
                <p class="font-titulares text-lg font-semibold">Tu cuenta</p>
                <ul class="mt-5 space-y-3 text-white/75">
                    @guest
                        <li><a href="{{ route('acceso') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Acceder</a></li>
                        <li><a href="{{ route('registro') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Registrarse</a></li>
                    @endguest
                    @auth
                        <li><a href="{{ route('cuenta') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Mi cuenta</a></li>
                        @if (auth()->user()?->esAdministrador())
                            <li><a href="{{ route('administracion.resumen') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Administración</a></li>
                        @endif
                        @if (auth()->user()?->esArtesano() || auth()->user()?->tienda)
                            <li><a href="{{ route('mi-tienda.resumen') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Mi tienda</a></li>
                        @endif
                    @endauth
                    @if (auth()->guest() || auth()->user()->esCliente())
                    <li><a href="{{ route('carrito.index') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Carrito</a></li>
                    @endif
                </ul>
            </nav>
            <nav aria-label="Información legal">
                <p class="font-titulares text-lg font-semibold">Legal</p>
                <ul class="mt-5 space-y-3 text-white/75">
                    <li><a href="{{ route('aviso-legal') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Aviso legal</a></li>
                    <li><a href="{{ route('privacidad') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Privacidad</a></li>
                    <li><a href="{{ route('terminos') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Términos</a></li>
                    <li><a href="{{ route('cookies') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Cookies</a></li>
                </ul>
            </nav>
        </div>
        <div class="border-t border-white/15">
            <div class="mx-auto max-w-[90rem] px-4 py-6 text-sm text-white/60 sm:px-8 lg:px-10">
                <p>© 2026 ArteLocal · Proyecto intermodular del Grado Superior de Desarrollo de Aplicaciones Web, en construcción paso a paso.</p>
            </div>
        </div>
    </footer>

    @include('componentes.banner-cookies')
</body>
</html>
