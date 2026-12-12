<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ArteLocal, tienda online para artesanos y comercio de proximidad. Compra hecho a mano, cerca de casa y sin intermediarios abusivos.">
    <title>ArteLocal — Artesanía y comercio de proximidad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col overflow-x-clip bg-white font-texto text-tinta antialiased">
    <div id="app"></div>

    <header data-cabecera class="cabecera-principal sticky top-0 z-40 border-b border-arena/80 bg-white/80 shadow-[0_1px_12px_rgb(34_28_21/0.04)] backdrop-blur-xl">
        <div class="mx-auto flex max-w-[90rem] items-center justify-between gap-4 px-4 py-3.5 sm:px-8 lg:px-10">
            <a href="#inicio" class="group flex shrink-0 items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="ArteLocal, ir al inicio">
                <span class="flex h-10 w-10 items-center justify-center rounded-t-full rounded-b-xl bg-gradient-to-b from-terracota-claro to-terracota font-titulares text-xl font-bold text-white shadow-md shadow-terracota/30 transition duration-300 group-hover:-rotate-3 group-hover:scale-105" aria-hidden="true">A</span>
                <span class="font-titulares text-xl font-bold tracking-tight sm:text-2xl">Arte<span class="text-terracota">Local</span></span>
            </a>
            <nav class="hidden items-center gap-6 text-sm font-medium lg:flex xl:gap-10" aria-label="Navegación principal">
                <a href="#inicio" aria-current="page" class="enlace-nav enlace-nav-activo whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Inicio</a>
                @guest
                    <a href="#categorias" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Categorías</a>
                @endguest
                <a href="{{ route('catalogo.index') }}" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Catálogo</a>
                <a href="{{ route('tiendas.index') }}" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Tiendas</a>
                @guest
                    <a href="#artesanos" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Para artesanos</a>
                    <a href="#planes" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Planes</a>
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
                    <a href="#categorias" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Categorías</a>
                @endguest
                <a href="{{ route('catalogo.index') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Catálogo</a>
                <a href="{{ route('tiendas.index') }}" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Tiendas</a>
                @guest
                    <a href="#artesanos" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Para artesanos</a>
                    <a href="#planes" class="flex min-h-12 items-center rounded-2xl px-4 py-3 text-base font-semibold text-tinta/85 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Planes</a>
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

    @if (session('mensaje'))
        <p class="border-b border-arena bg-oliva-suave px-5 py-3 text-center font-medium text-oliva-oscuro" role="status">{{ session('mensaje') }}</p>
    @endif

    @if (session('aviso'))
        <p class="border-b border-arena bg-terracota-suave px-5 py-3 text-center font-medium text-terracota-oscuro" role="status">{{ session('aviso') }}</p>
    @endif

    <main id="inicio" class="flex-1">
        @guest
        <section class="relative overflow-hidden bg-gradient-to-b from-crema via-crema/70 to-white">
            <div class="patron-puntos absolute inset-y-0 right-0 hidden w-2/5 opacity-70 lg:block" aria-hidden="true"></div>
            <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-oliva-suave/60 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-[90rem] items-center gap-10 px-4 pt-12 pb-16 sm:gap-14 sm:pt-16 sm:pb-20 sm:px-8 lg:px-10 lg:grid-cols-2 lg:gap-16 lg:pt-24 lg:pb-28">
                <div data-revelar>
                    <h1 class="font-titulares text-[2.35rem] leading-[1.08] font-bold tracking-tight text-balance sm:text-5xl lg:text-6xl xl:text-7xl">
                        Compra a los artesanos de tu tierra, <span class="texto-degradado">sin intermediarios abusivos</span>
                    </h1>
                    <p class="mt-7 max-w-xl text-lg leading-relaxed text-tinta/75">
                        Piezas con historia de pequeños talleres andaluces en una sola tienda. Compras directamente a quien las hace, y esa persona cobra lo justo por su trabajo.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:mt-10 sm:flex-row sm:flex-wrap sm:gap-4">
                        <a href="#categorias" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-7 py-3.5 text-center font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro hover:shadow-lg hover:shadow-terracota/25 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver categorías</a>
                        <a href="#artesanos" class="inline-flex min-h-12 items-center justify-center boton-secundario rounded-full border-2 border-oliva bg-white px-7 py-3.5 text-center font-semibold text-oliva transition hover:-translate-y-0.5 hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">Vender en ArteLocal</a>
                    </div>
                    <ul class="mt-8 flex flex-wrap gap-2.5" aria-label="Garantías de ArteLocal">
                        <li class="distintivo-confianza"><svg class="h-4 w-4 text-oliva" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>Pago seguro con Stripe</li>
                        <li class="distintivo-confianza"><svg class="h-4 w-4 text-oliva" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>Envío desde el taller</li>
                        <li class="distintivo-confianza"><svg class="h-4 w-4 text-oliva" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.6A8.5 8.5 0 1 1 21 11.5Z"/></svg>Trato directo</li>
                    </ul>
                </div>
                <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                    <div class="absolute -top-8 -right-4 h-32 w-32 rounded-full bg-oliva-suave" aria-hidden="true"></div>
                    <div class="absolute -bottom-10 -left-6 h-24 w-24 rounded-full border-[10px] border-terracota-suave" aria-hidden="true"></div>
                    <div data-revelar class="flotacion-suave relative rounded-t-[7rem] rounded-b-[2rem] sm:rounded-t-[11rem] border border-arena bg-white p-3 shadow-[0_24px_50px_-20px_rgb(140_59_26/0.35)]">
                        <div class="patron-puntos-suave relative overflow-hidden rounded-t-[6.5rem] rounded-b-[1.6rem] bg-gradient-to-b from-terracota-suave/80 via-crema to-white px-4 pt-10 pb-7 sm:rounded-t-[10rem] sm:px-8 sm:pt-12">
                            <p class="text-center font-titulares text-2xl font-semibold text-tinta sm:text-3xl">Tu escaparate en ArteLocal</p>
                            <div class="mx-auto mt-7 max-w-sm rounded-3xl border border-arena bg-white p-5 text-left shadow-[0_18px_36px_-20px_rgb(34_28_21/0.45)]" aria-hidden="true">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-t-full rounded-b-xl bg-oliva font-titulares text-lg font-bold text-white">T</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-titulares text-lg leading-tight font-semibold text-tinta">Taller de ejemplo</span>
                                        <span class="block text-xs font-medium text-tinta/60">Tienda artesana · Andalucía</span>
                                    </span>
                                    <span class="rounded-full bg-crema px-2.5 py-1 text-[11px] font-bold tracking-wide text-terracota-oscuro uppercase ring-1 ring-arena">Ejemplo</span>
                                </div>
                                <div class="patron-rayas relative mt-5 flex h-28 items-end justify-center gap-4 overflow-hidden rounded-2xl bg-gradient-to-r from-terracota-suave via-crema to-oliva-suave px-6">
                                    <span class="h-16 w-12 rounded-t-full bg-terracota/80"></span>
                                    <span class="h-20 w-14 rounded-t-full bg-oliva/80"></span>
                                    <span class="h-14 w-11 rounded-t-full bg-terracota-claro/80"></span>
                                </div>
                                <div class="mt-5 grid grid-cols-3 gap-3">
                                    <span class="block">
                                        <span class="flex aspect-square items-center justify-center rounded-2xl bg-crema ring-1 ring-arena/70"><span class="h-9 w-7 rounded-t-full bg-terracota/70"></span></span>
                                        <span class="mt-2.5 block h-2 w-4/5 rounded-full bg-arena"></span>
                                        <span class="mt-1.5 block h-2 w-2/5 rounded-full bg-terracota-suave"></span>
                                    </span>
                                    <span class="block">
                                        <span class="flex aspect-square items-center justify-center rounded-2xl bg-oliva-suave/70 ring-1 ring-arena/70"><span class="h-9 w-9 rounded-full border-[7px] border-oliva/70"></span></span>
                                        <span class="mt-2.5 block h-2 w-4/5 rounded-full bg-arena"></span>
                                        <span class="mt-1.5 block h-2 w-2/5 rounded-full bg-terracota-suave"></span>
                                    </span>
                                    <span class="block">
                                        <span class="flex aspect-square items-center justify-center rounded-2xl bg-crema ring-1 ring-arena/70"><span class="h-9 w-7 rounded-b-full bg-oliva/70"></span></span>
                                        <span class="mt-2.5 block h-2 w-4/5 rounded-full bg-arena"></span>
                                        <span class="mt-1.5 block h-2 w-2/5 rounded-full bg-terracota-suave"></span>
                                    </span>
                                </div>
                                <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-arena/80 pt-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-tinta/60">
                                        <svg class="h-4 w-4 text-oliva" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>
                                        Envío desde el taller
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-terracota px-4 py-2 text-sm font-semibold text-white">Visitar tienda
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </span>
                                </div>
                            </div>
                            <p class="mx-auto mt-6 max-w-sm text-center text-sm leading-relaxed text-tinta/65">Maqueta ilustrativa: cada artesano tendrá su propio escaparate con su historia y sus piezas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-b border-arena/80 bg-white" aria-label="Valores de ArteLocal">
            <div class="mx-auto grid max-w-[90rem] gap-8 px-4 py-12 sm:px-8 md:grid-cols-3 md:gap-8 lg:px-10 lg:py-16">
                <div data-revelar class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-terracota-suave text-terracota" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21c-4 0-7-3-7-7V6l7-3 7 3v8c0 4-3 7-7 7Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <h2 class="font-titulares text-xl font-semibold">Hecho a mano</h2>
                        <p class="mt-1.5 leading-relaxed text-tinta/70">Piezas únicas o en series cortas, con el tiempo y el cuidado que no cabe en una cadena de montaje.</p>
                    </div>
                </div>
                <div data-revelar class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-oliva-suave text-oliva" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg>
                    </span>
                    <div>
                        <h2 class="font-titulares text-xl font-semibold">Comercio de proximidad</h2>
                        <p class="mt-1.5 leading-relaxed text-tinta/70">El dinero se queda en tu entorno y ayuda a que los talleres y tiendas de siempre sigan abiertos.</p>
                    </div>
                </div>
                <div data-revelar class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-terracota-suave text-terracota" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.6A8.5 8.5 0 1 1 21 11.5Z"/></svg>
                    </span>
                    <div>
                        <h2 class="font-titulares text-xl font-semibold">Trato directo</h2>
                        <p class="mt-1.5 leading-relaxed text-tinta/70">Sabes quién hace lo que compras y puedes preguntarle por su proceso, sus materiales y sus plazos.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="categorias" class="scroll-mt-24 bg-gradient-to-b from-white to-crema/70">
            <div class="mx-auto max-w-[90rem] px-4 py-14 sm:px-8 sm:py-20 lg:px-10 lg:py-24">
                <div class="max-w-2xl">
                    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                        Categorías
                    </p>
                    <h2 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Oficios de siempre, tienda de hoy</h2>
                    <p class="mt-4 text-lg leading-relaxed text-tinta/70">Seis oficios para empezar, cada uno con su espacio para mostrar qué hace, cómo lo hace y qué puedes comprarle. Elige un oficio y entra a conocer a sus artesanos.</p>
                </div>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-12 lg:grid-cols-3 xl:grid-cols-3">
                    <article data-revelar class="group flex flex-col rounded-3xl border border-arena bg-gradient-to-b from-crema to-white p-6 sm:p-7 transition duration-300 hover:-translate-y-1.5 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-terracota text-white shadow-md shadow-terracota/25 transition duration-300 group-hover:-rotate-3 group-hover:scale-105 group-hover:bg-terracota-oscuro" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6M10 3c0 3-3 4-3 8a5 5 0 0 0 10 0c0-4-3-5-3-8"/><path d="M7 21h10"/></svg>
                        </span>
                        <h3 id="titulo-ceramica" class="mt-6 font-titulares text-2xl font-semibold">Cerámica</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Barro, torno y horno con raíz andaluza: cada pieza sale distinta porque la hacen unas manos, no un molde industrial.</p>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Ejemplos de productos">
                            <li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Vajillas</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Jarrones</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Macetas</li>
                        </ul>
                        <a href="{{ route('catalogo.index', ['categoria' => 'ceramica']) }}" aria-describedby="titulo-ceramica" class="mt-auto inline-flex items-center gap-2 self-start pt-7 font-semibold text-terracota transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                            Ver productos
                            <svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                    <article data-revelar class="group flex flex-col rounded-3xl border border-arena bg-white p-6 sm:p-7 transition duration-300 hover:-translate-y-1.5 hover:border-oliva/40 hover:shadow-[0_20px_40px_-20px_rgb(91_98_54/0.45)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-oliva text-white shadow-md shadow-oliva/25 transition duration-300 group-hover:-rotate-3 group-hover:scale-105 group-hover:bg-oliva-oscuro" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6c3-2 5 2 8 0s5 2 8 0M4 12c3-2 5 2 8 0s5 2 8 0M4 18c3-2 5 2 8 0s5 2 8 0"/></svg>
                        </span>
                        <h3 id="titulo-textil" class="mt-6 font-titulares text-2xl font-semibold">Textil</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Tejidos y prendas hechos despacio, lejos de la moda de usar y tirar, pensados para durar años en casa.</p>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Ejemplos de productos">
                            <li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Mantas</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Bordados</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Bolsos</li>
                        </ul>
                        <a href="{{ route('catalogo.index', ['categoria' => 'textil']) }}" aria-describedby="titulo-textil" class="mt-auto inline-flex items-center gap-2 self-start pt-7 font-semibold text-oliva transition hover:text-oliva-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">
                            Ver productos
                            <svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                    <article data-revelar class="group flex flex-col rounded-3xl border border-arena bg-gradient-to-b from-crema to-white p-6 sm:p-7 transition duration-300 hover:-translate-y-1.5 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-terracota text-white shadow-md shadow-terracota/25 transition duration-300 group-hover:-rotate-3 group-hover:scale-105 group-hover:bg-terracota-oscuro" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4"/></svg>
                        </span>
                        <h3 id="titulo-madera" class="mt-6 font-titulares text-2xl font-semibold">Madera</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Olivo y otras maderas cercanas trabajadas a mano, con vetas que hacen única cada pieza que sale del banco.</p>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Ejemplos de productos">
                            <li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Tablas</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Muebles pequeños</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Juguetes</li>
                        </ul>
                        <a href="{{ route('catalogo.index', ['categoria' => 'madera']) }}" aria-describedby="titulo-madera" class="mt-auto inline-flex items-center gap-2 self-start pt-7 font-semibold text-terracota transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                            Ver productos
                            <svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                    <article data-revelar class="group flex flex-col rounded-3xl border border-arena bg-white p-6 sm:p-7 transition duration-300 hover:-translate-y-1.5 hover:border-oliva/40 hover:shadow-[0_20px_40px_-20px_rgb(91_98_54/0.45)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-oliva text-white shadow-md shadow-oliva/25 transition duration-300 group-hover:-rotate-3 group-hover:scale-105 group-hover:bg-oliva-oscuro" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19C5 10 11 4 20 4c0 9-6 15-15 15Z"/><path d="M5 19c3-6 7-10 12-12"/></svg>
                        </span>
                        <h3 id="titulo-cosmetica" class="mt-6 font-titulares text-2xl font-semibold">Cosmética natural</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Elaborada en pequeños lotes con ingredientes cercanos y fórmulas sencillas, sin prisa y sin artificios.</p>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Ejemplos de productos">
                            <li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Jabones</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Aceites</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Bálsamos</li>
                        </ul>
                        <a href="{{ route('catalogo.index', ['categoria' => 'cosmetica-natural']) }}" aria-describedby="titulo-cosmetica" class="mt-auto inline-flex items-center gap-2 self-start pt-7 font-semibold text-oliva transition hover:text-oliva-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">
                            Ver productos
                            <svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                    <article data-revelar class="group flex flex-col rounded-3xl border border-arena bg-gradient-to-b from-crema to-white p-6 sm:p-7 transition duration-300 hover:-translate-y-1.5 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-terracota text-white shadow-md shadow-terracota/25 transition duration-300 group-hover:-rotate-3 group-hover:scale-105 group-hover:bg-terracota-oscuro" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3h8M9 3v4l-2 3v11h10V10l-2-3V3"/><path d="M7 14h10"/></svg>
                        </span>
                        <h3 id="titulo-alimentacion" class="mt-6 font-titulares text-2xl font-semibold">Alimentación artesana</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Productos de despensa hechos como antes, en obradores y almazaras de la tierra, con nombre y apellidos.</p>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Ejemplos de productos">
                            <li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Aceite de oliva</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Conservas</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Dulces</li>
                        </ul>
                        <a href="{{ route('catalogo.index', ['categoria' => 'alimentacion-artesana']) }}" aria-describedby="titulo-alimentacion" class="mt-auto inline-flex items-center gap-2 self-start pt-7 font-semibold text-terracota transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                            Ver productos
                            <svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                    <article data-revelar class="group flex flex-col rounded-3xl border border-arena bg-white p-6 sm:p-7 transition duration-300 hover:-translate-y-1.5 hover:border-oliva/40 hover:shadow-[0_20px_40px_-20px_rgb(91_98_54/0.45)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-oliva text-white shadow-md shadow-oliva/25 transition duration-300 group-hover:-rotate-3 group-hover:scale-105 group-hover:bg-oliva-oscuro" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 5 6-5 12L7 9l5-6Z"/><path d="M7 9h10M12 3 9.5 9 12 21l2.5-12L12 3"/></svg>
                        </span>
                        <h3 id="titulo-joyeria" class="mt-6 font-titulares text-2xl font-semibold">Joyería</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Piezas de autor diseñadas y acabadas en el taller, en plata y otros materiales nobles, una a una.</p>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Ejemplos de productos">
                            <li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Pendientes</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Colgantes</li><li class="rounded-full bg-crema px-3 py-1 text-xs font-semibold text-tinta/70 ring-1 ring-arena">Anillos</li>
                        </ul>
                        <a href="{{ route('catalogo.index', ['categoria' => 'joyeria']) }}" aria-describedby="titulo-joyeria" class="mt-auto inline-flex items-center gap-2 self-start pt-7 font-semibold text-oliva transition hover:text-oliva-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">
                            Ver productos
                            <svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        @if ($tiendasDestacadas->isNotEmpty())
            <section id="tiendas" class="scroll-mt-24 border-t border-arena/80 bg-white" aria-labelledby="titulo-tiendas-destacadas">
                <div class="mx-auto max-w-[90rem] px-4 py-14 sm:px-8 sm:py-20 lg:px-10">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div class="max-w-2xl">
                            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                                <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                                Tiendas artesanas
                            </p>
                            <h2 id="titulo-tiendas-destacadas" class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Talleres con nombre propio</h2>
                            <p class="mt-4 text-lg leading-relaxed text-tinta/70">Detrás de cada pieza hay una persona y un taller. Conócelos y entra en su escaparate.</p>
                        </div>
                        <a href="{{ route('tiendas.index') }}" class="inline-flex min-h-11 items-center rounded-full border-2 border-terracota px-6 py-2.5 font-semibold text-terracota transition hover:bg-terracota hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver todas las tiendas</a>
                    </div>
                    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($tiendasDestacadas as $tienda)
                            <article data-revelar class="group flex flex-col tarjeta-moderna rounded-3xl border border-arena bg-gradient-to-b from-crema/70 to-white p-6 transition duration-300 hover:-translate-y-1.5 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)] sm:p-7">
                                <div class="flex items-center gap-4">
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-t-full rounded-b-2xl bg-gradient-to-b from-oliva to-oliva-oscuro font-titulares text-2xl font-bold text-white shadow-md shadow-oliva/25 transition duration-300 group-hover:-rotate-3 group-hover:scale-105" aria-hidden="true">{{ mb_strtoupper(mb_substr($tienda->nombre, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <h3 class="truncate font-titulares text-2xl leading-tight font-semibold">{{ $tienda->nombre }}</h3>
                                        @if ($tienda->localidad)
                                            <p class="mt-0.5 font-medium text-tinta/60">{{ $tienda->localidad }}</p>
                                        @endif
                                    </div>
                                </div>
                                @if ($tienda->descripcion)
                                    <p class="mt-4 line-clamp-3 leading-relaxed text-tinta/70">{{ $tienda->descripcion }}</p>
                                @endif
                                <p class="mt-4 text-sm font-semibold text-tinta/60">{{ $tienda->productos_activos }} {{ $tienda->productos_activos === 1 ? 'producto activo' : 'productos activos' }}</p>
                                <div class="flex-1"></div>
                                <a href="{{ route('tienda.mostrar', $tienda->slug) }}" class="mt-6 inline-flex min-h-11 items-center gap-2 self-start rounded-full border-2 border-terracota px-6 py-2.5 font-semibold text-terracota transition hover:bg-terracota hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Visitar tienda
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section id="artesanos" class="relative scroll-mt-24 overflow-hidden bg-gradient-to-b from-oliva to-oliva-oscuro text-white">
            <div class="absolute -top-20 right-0 h-72 w-72 rounded-full bg-white/5" aria-hidden="true"></div>
            <div class="absolute -bottom-28 -left-16 h-72 w-72 rounded-full border-[24px] border-white/5" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-[90rem] px-4 py-14 sm:px-8 sm:py-20 lg:px-10 lg:py-24">
                <div class="grid items-end gap-6 lg:grid-cols-2">
                    <div>
                        <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-oliva-suave uppercase">
                            <span class="h-px w-10 bg-oliva-suave" aria-hidden="true"></span>
                            Para artesanos
                        </p>
                        <h2 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Tu taller, tu tienda, tus normas</h2>
                    </div>
                    <p class="text-lg leading-relaxed text-white/85">ArteLocal está pensado para que un taller pequeño o una tienda de barrio venda por internet sin programar y sin entregar su margen a un gigante.</p>
                </div>
                <ol class="relative mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-3">
                    <li data-revelar class="rounded-3xl border border-white/15 bg-white/10 p-6 sm:p-8 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white/[0.14] hover:shadow-[0_20px_40px_-20px_rgb(0_0_0/0.45)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-oliva-suave to-white font-titulares text-2xl font-bold text-oliva-oscuro shadow-md" aria-hidden="true">1</span>
                        <h3 class="mt-6 font-titulares text-2xl font-semibold">Crea tu tienda</h3>
                        <p class="mt-2.5 leading-relaxed text-white/85">Regístrate, ponle nombre a tu espacio y cuenta quién eres y cómo trabajas. Sin tocar una línea de código.</p>
                    </li>
                    <li data-revelar class="rounded-3xl border border-white/15 bg-white/10 p-6 sm:p-8 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white/[0.14] hover:shadow-[0_20px_40px_-20px_rgb(0_0_0/0.45)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-oliva-suave to-white font-titulares text-2xl font-bold text-oliva-oscuro shadow-md" aria-hidden="true">2</span>
                        <h3 class="mt-6 font-titulares text-2xl font-semibold">Sube tus productos</h3>
                        <p class="mt-2.5 leading-relaxed text-white/85">Añade fotos, precios y existencias desde un panel sencillo, pensado para el día a día del taller.</p>
                    </li>
                    <li data-revelar class="rounded-3xl border border-white/15 bg-white/10 p-6 sm:p-8 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white/[0.14] hover:shadow-[0_20px_40px_-20px_rgb(0_0_0/0.45)]">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-oliva-suave to-white font-titulares text-2xl font-bold text-oliva-oscuro shadow-md" aria-hidden="true">3</span>
                        <h3 class="mt-6 font-titulares text-2xl font-semibold">Cobra con Stripe</h3>
                        <p class="mt-2.5 leading-relaxed text-white/85">Los pagos se procesan con Stripe, una pasarela externa segura: tu tienda nunca toca los datos de tarjeta.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section id="planes" class="scroll-mt-24 bg-gradient-to-b from-crema to-white">
            <div class="mx-auto max-w-[90rem] px-4 py-14 sm:px-8 sm:py-20 lg:px-10 lg:py-24">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="flex items-center justify-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                        Planes
                        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                    </p>
                    <h2 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Precios claros, sin letra pequeña</h2>
                    <p class="mt-4 text-lg leading-relaxed text-tinta/70">Empieza gratis y crece cuando tu tienda lo necesite. La comisión baja a medida que subes de plan, el pago anual sale a dos meses gratis y Taller incluye 14 días de prueba sin tarjeta.</p>
                </div>
                <div class="mt-10 grid items-stretch gap-6 md:grid-cols-3 lg:mt-14 lg:gap-5">
                    <article data-revelar class="tarjeta-moderna flex h-full flex-col rounded-3xl border border-arena bg-white p-6 sm:p-8 transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_40px_-24px_rgb(34_28_21/0.4)]">
                        <h3 class="font-titulares text-2xl font-semibold">Semilla</h3>
                        <p class="mt-5"><span class="font-titulares text-5xl font-bold">0 €</span><span class="text-tinta/60"> /mes</span></p>
                        <p class="mt-2 text-sm font-medium text-tinta/60">Sin coste anual</p>
                        <p class="mt-3 leading-relaxed text-tinta/70 lg:min-h-12">Para dar el primer paso y probar la venta en línea sin coste fijo.</p>
                        <ul class="mt-7 flex-1 space-y-3 border-t border-arena/80 pt-7 text-tinta/80">
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Comisión del 5 % por venta</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Hasta 10 productos</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>1 usuario</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>1 GB de almacenamiento</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Subdominio de ArteLocal</li>
                        </ul>
                        <a href="{{ route('registro') }}" class="boton-secundario mt-9 rounded-full border-2 border-terracota px-6 py-3 text-center font-semibold text-terracota transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Empezar gratis</a>
                    </article>
                    <article data-revelar class="relative flex h-full flex-col rounded-3xl border-2 border-terracota bg-gradient-to-b from-white via-crema/60 to-terracota-suave/50 p-6 sm:p-8 shadow-[0_32px_56px_-24px_rgb(140_59_26/0.6)] transition duration-300 hover:-translate-y-1 lg:scale-[1.03]">
                        <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-br from-terracota-claro to-terracota px-4 py-1 text-sm font-bold whitespace-nowrap text-white shadow-md shadow-terracota/30">Recomendado</span>
                        <h3 class="font-titulares text-2xl font-semibold text-terracota-oscuro">Taller</h3>
                        <p class="mt-5"><span class="font-titulares text-5xl font-bold">12 €</span><span class="text-tinta/60"> /mes</span></p>
                        <p class="mt-2 text-sm font-medium text-tinta/60">o 120 €/año · dos meses gratis</p>
                        <p class="mt-3 leading-relaxed text-tinta/70 lg:min-h-12">Para talleres que ya venden y quieren crecer con su propia marca.</p>
                        <ul class="mt-7 flex-1 space-y-3 border-t border-terracota-suave pt-7 text-tinta/80">
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Comisión del 3 % por venta</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Hasta 100 productos</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>10 GB de almacenamiento</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Dominio propio</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Informes básicos</li>
                        </ul>
                        <a href="{{ route('registro') }}" class="mt-9 boton-principal rounded-full px-6 py-3 text-center font-semibold text-white shadow-md shadow-terracota/25 transition hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear mi tienda</a>
                    </article>
                    <article data-revelar class="tarjeta-moderna flex h-full flex-col rounded-3xl border border-arena bg-white p-6 sm:p-8 transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_40px_-24px_rgb(34_28_21/0.4)]">
                        <h3 class="font-titulares text-2xl font-semibold">Cooperativa</h3>
                        <p class="mt-5"><span class="font-titulares text-5xl font-bold">29 €</span><span class="text-tinta/60"> /mes</span></p>
                        <p class="mt-2 text-sm font-medium text-tinta/60">o 290 €/año · dos meses gratis</p>
                        <p class="mt-3 leading-relaxed text-tinta/70 lg:min-h-12">Para equipos y colectivos que venden juntos bajo un mismo techo.</p>
                        <ul class="mt-7 flex-1 space-y-3 border-t border-arena/80 pt-7 text-tinta/80">
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Comisión del 1,5 % por venta</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Productos ilimitados</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>3 usuarios</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>50 GB de almacenamiento</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Facturas PDF automáticas</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Soporte prioritario</li>
                        </ul>
                        <a href="{{ route('registro') }}" class="boton-secundario mt-9 rounded-full border-2 border-terracota px-6 py-3 text-center font-semibold text-terracota transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear mi cooperativa</a>
                    </article>
                </div>
            </div>
        </section>
        @endguest

        @auth
            <section class="relative overflow-hidden bg-gradient-to-b from-crema via-crema/70 to-white">
                <div class="relative mx-auto max-w-[90rem] px-4 pt-12 pb-14 sm:px-8 lg:px-10">
                    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                        Tu ArteLocal
                    </p>
                    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Hola, {{ auth()->user()->name }}</h1>
                    <p class="mt-4 max-w-2xl text-lg leading-relaxed text-tinta/70">Qué bueno verte por aquí. Esto es lo tuyo, sin rodeos: tus accesos, las tiendas y las piezas más recientes.</p>

                    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <a href="{{ route('catalogo.index') }}" class="group tarjeta-moderna flex flex-col rounded-3xl border border-arena bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                            <h2 class="font-titulares text-xl font-semibold">Catálogo</h2>
                            <p class="mt-2 flex-1 leading-relaxed text-tinta/70">Todas las piezas de los talleres, con buscador y categorías.</p>
                            <span class="mt-4 font-semibold text-terracota">Ver productos →</span>
                        </a>
                        <a href="{{ route('tiendas.index') }}" class="group tarjeta-moderna flex flex-col rounded-3xl border border-arena bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                            <h2 class="font-titulares text-xl font-semibold">Tiendas</h2>
                            <p class="mt-2 flex-1 leading-relaxed text-tinta/70">Conoce los talleres y entra en su escaparate.</p>
                            <span class="mt-4 font-semibold text-terracota">Ver tiendas →</span>
                        </a>
                        @if (auth()->guest() || auth()->user()->esCliente())
                        <a href="{{ route('carrito.index') }}" class="group tarjeta-moderna flex flex-col rounded-3xl border border-arena bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                            <h2 class="font-titulares text-xl font-semibold">Tu carrito</h2>
                            <p class="mt-2 flex-1 leading-relaxed text-tinta/70">
                                @if (array_sum(session('carrito', [])) > 0)
                                    Tienes {{ array_sum(session('carrito', [])) }} {{ array_sum(session('carrito', [])) === 1 ? 'pieza' : 'piezas' }} esperando.
                                @else
                                    Todavía está vacío. Las piezas te esperan en el catálogo.
                                @endif
                            </p>
                            <span class="mt-4 font-semibold text-terracota">Ver carrito →</span>
                        </a>
                        @endif
                        <a href="{{ route('cuenta') }}" class="group tarjeta-moderna flex flex-col rounded-3xl border border-arena bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                            <h2 class="font-titulares text-xl font-semibold">Mi cuenta</h2>
                            <p class="mt-2 flex-1 leading-relaxed text-tinta/70">Tu perfil y tus direcciones de envío.</p>
                            <span class="mt-4 font-semibold text-terracota">Gestionar cuenta →</span>
                        </a>
                    </div>

                    @if ($miTienda)
                        <div class="mt-5 grid gap-5 lg:grid-cols-2">
                            <section class="rounded-3xl border border-oliva/30 bg-oliva-suave/50 p-6 sm:p-7" aria-labelledby="titulo-mi-tienda">
                                <h2 id="titulo-mi-tienda" class="font-titulares text-2xl font-semibold">{{ $miTienda->nombre }}</h2>
                                <p class="mt-2 leading-relaxed text-tinta/75">
                                    Plan {{ $miTienda->plan_formateado }} ·
                                    @if ($miTienda->limiteProductos() === null)
                                        {{ $miTienda->productos()->count() }} productos, sin límite.
                                    @else
                                        {{ $miTienda->productos()->count() }} de {{ $miTienda->limiteProductos() }} productos de tu plan.
                                    @endif
                                </p>
                                <div class="mt-5 flex flex-wrap gap-3">
                                    <a href="{{ route('mi-tienda.resumen') }}" class="inline-flex min-h-11 items-center boton-principal rounded-full px-6 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Gestionar mi tienda</a>
                                    <a href="{{ route('tienda.mostrar', $miTienda->slug) }}" class="inline-flex min-h-11 items-center rounded-full border-2 border-oliva bg-white px-6 py-2.5 font-semibold text-oliva transition hover:bg-oliva hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">Ver mi página pública</a>
                                    <a href="{{ route('mi-tienda.plan.index') }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2.5 font-semibold text-terracota underline underline-offset-4 transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cambiar de plan</a>
                                </div>
                            </section>
                            <section class="rounded-3xl border border-arena bg-white p-6 sm:p-7" aria-labelledby="titulo-direcciones">
                                <h2 id="titulo-direcciones" class="font-titulares text-2xl font-semibold">Tus direcciones</h2>
                                <p class="mt-2 leading-relaxed text-tinta/75">Ten tu dirección de envío lista para cuando llegue el pago en línea.</p>
                                <a href="{{ route('cuenta.direcciones.index') }}" class="mt-5 inline-flex min-h-11 items-center rounded-full border-2 border-terracota px-6 py-2.5 font-semibold text-terracota transition hover:bg-terracota hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver mis direcciones</a>
                            </section>
                        </div>
                    @elseif (auth()->user()->esArtesano())
                        <section class="mt-5 rounded-3xl border border-oliva/30 bg-oliva-suave/50 p-6 sm:p-7" aria-labelledby="titulo-crear-tienda">
                            <h2 id="titulo-crear-tienda" class="font-titulares text-2xl font-semibold">Tu tienda aún no existe</h2>
                            <p class="mt-2 max-w-2xl leading-relaxed text-tinta/75">Crea tu escaparate en un minuto y empieza con el plan Semilla, gratis.</p>
                            <a href="{{ route('mi-tienda.crear') }}" class="mt-5 inline-flex min-h-11 items-center boton-principal rounded-full px-6 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear mi tienda</a>
                        </section>
                    @else
                        <section class="mt-5 rounded-3xl border border-arena bg-white p-6 sm:p-7" aria-labelledby="titulo-direcciones">
                            <h2 id="titulo-direcciones" class="font-titulares text-2xl font-semibold">Tus direcciones</h2>
                            <p class="mt-2 max-w-2xl leading-relaxed text-tinta/75">Ten tu dirección de envío lista para cuando llegue el pago en línea.</p>
                            <a href="{{ route('cuenta.direcciones.index') }}" class="mt-5 inline-flex min-h-11 items-center rounded-full border-2 border-terracota px-6 py-2.5 font-semibold text-terracota transition hover:bg-terracota hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver mis direcciones</a>
                        </section>
                    @endif

                    @if (auth()->user()->esAdministrador())
                        <section class="mt-5 rounded-3xl border border-terracota/30 bg-terracota-suave/40 p-6 sm:p-7" aria-labelledby="titulo-administracion">
                            <h2 id="titulo-administracion" class="font-titulares text-2xl font-semibold">Administración</h2>
                            <p class="mt-2 leading-relaxed text-tinta/75">{{ $totalTiendas }} tiendas · {{ $totalProductos }} productos · {{ $totalUsuarios }} usuarios registrados.</p>
                            <a href="{{ route('administracion.resumen') }}" class="mt-5 inline-flex min-h-11 items-center boton-principal rounded-full px-6 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Abrir el panel</a>
                        </section>
                    @endif
                </div>
            </section>

            @if ($tiendasDestacadas->isNotEmpty())
                <section class="bg-white" aria-labelledby="titulo-tiendas-autenticado">
                    <div class="mx-auto max-w-[90rem] px-4 py-12 sm:px-8 lg:px-10">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <h2 id="titulo-tiendas-autenticado" class="font-titulares text-3xl font-bold tracking-tight sm:text-4xl">Tiendas de la casa</h2>
                            <a href="{{ route('tiendas.index') }}" class="font-semibold text-terracota underline underline-offset-4 transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver todas las tiendas</a>
                        </div>
                        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($tiendasDestacadas->take(3) as $tienda)
                                <article class="group flex flex-col tarjeta-moderna rounded-3xl border border-arena bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-terracota/40 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)]">
                                    <div class="flex items-center gap-4">
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-t-full rounded-b-2xl bg-gradient-to-b from-oliva to-oliva-oscuro font-titulares text-xl font-bold text-white" aria-hidden="true">{{ mb_strtoupper(mb_substr($tienda->nombre, 0, 1)) }}</span>
                                        <div class="min-w-0">
                                            <h3 class="truncate font-titulares text-xl leading-tight font-semibold">{{ $tienda->nombre }}</h3>
                                            @if ($tienda->localidad)
                                                <p class="text-sm font-medium text-tinta/60">{{ $tienda->localidad }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="mt-4 text-sm font-semibold text-tinta/60">{{ $tienda->productos_activos }} {{ $tienda->productos_activos === 1 ? 'producto activo' : 'productos activos' }}</p>
                                    <div class="flex-1"></div>
                                    <a href="{{ route('tienda.mostrar', $tienda->slug) }}" class="mt-5 inline-flex min-h-11 items-center gap-2 self-start rounded-full border-2 border-terracota px-5 py-2 font-semibold text-terracota transition hover:bg-terracota hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Visitar tienda →</a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if ($productosDestacados->isNotEmpty())
                <section class="bg-gradient-to-b from-white to-crema/70" aria-labelledby="titulo-recientes">
                    <div class="mx-auto max-w-[90rem] px-4 py-12 pb-16 sm:px-8 lg:px-10">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <h2 id="titulo-recientes" class="font-titulares text-3xl font-bold tracking-tight sm:text-4xl">Piezas recientes</h2>
                            <a href="{{ route('catalogo.index') }}" class="font-semibold text-terracota underline underline-offset-4 transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver todo el catálogo</a>
                        </div>
                        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($productosDestacados as $producto)
                                <article class="group flex flex-col tarjeta-moderna overflow-hidden rounded-3xl border border-arena bg-white transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)]">
                                    <a href="{{ route('producto.mostrar', $producto) }}" class="patron-puntos-suave relative block aspect-[4/3] overflow-hidden bg-gradient-to-b from-crema to-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="Ver la ficha de {{ $producto->nombre }}">
                                        @if ($producto->imagen)
                                            <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-500 ease-out group-hover:scale-110">
                                        @else
                                            <span class="absolute inset-0 flex items-center justify-center" aria-hidden="true"><span class="flex h-20 w-20 items-center justify-center rounded-t-full rounded-b-3xl bg-terracota font-titulares text-4xl font-bold text-white">A</span></span>
                                        @endif
                                    </a>
                                    <div class="flex flex-1 flex-col p-5">
                                        <h3 class="font-titulares text-lg leading-snug font-semibold"><a href="{{ route('producto.mostrar', $producto) }}" class="rounded-md transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $producto->nombre }}</a></h3>
                                        @if ($producto->tienda)
                                            <a href="{{ route('tienda.mostrar', $producto->tienda->slug) }}" class="mt-2 inline-flex max-w-full items-center gap-2 self-start rounded-full bg-oliva-suave px-3 py-1 text-sm font-semibold text-oliva-oscuro ring-1 ring-oliva/25 transition hover:bg-oliva hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva"><span class="truncate">{{ $producto->tienda->nombre }}</span></a>
                                        @endif
                                        <p class="mt-auto pt-4 font-titulares text-xl font-bold text-terracota-oscuro">{{ $producto->precio_formateado }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif
        @endauth
    </main>

    <footer class="bg-gradient-to-b from-tinta to-[#171310] text-white">
        <div class="mx-auto grid max-w-[90rem] gap-10 px-4 py-16 sm:px-8 md:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr] lg:gap-14 lg:px-10">
            <div>
                <a href="#inicio" class="inline-flex items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave" aria-label="ArteLocal, ir al inicio">
                    <span class="flex h-10 w-10 items-center justify-center rounded-t-full rounded-b-xl bg-gradient-to-b from-terracota-claro to-terracota font-titulares shadow-md shadow-terracota/30 text-xl font-bold text-white" aria-hidden="true">A</span>
                    <span class="font-titulares text-2xl font-bold">Arte<span class="text-terracota-suave">Local</span></span>
                </a>
                <p class="mt-4 max-w-xs leading-relaxed text-white/70">Tienda en línea para artesanos y comercio de proximidad, nacida en Andalucía.</p>
                <p class="mt-5 text-sm font-medium text-white/50">Del taller a tu casa.</p>
            </div>
            <nav aria-label="Secciones de ArteLocal">
                <p class="font-titulares text-lg font-semibold">Explora</p>
                <ul class="mt-5 space-y-3 text-white/75">
                    <li><a href="#inicio" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Inicio</a></li>
                    @guest
                        <li><a href="#categorias" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Categorías</a></li>
                    @endguest
                    <li><a href="{{ route('catalogo.index') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Catálogo</a></li>
                    <li><a href="{{ route('tiendas.index') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Tiendas</a></li>
                    @guest
                        <li><a href="#artesanos" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Para artesanos</a></li>
                    @endguest
                    @guest
                        <li><a href="#planes" class="enlace-pie inline-flex min-h-11 items-center rounded-md py-1 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Planes</a></li>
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
