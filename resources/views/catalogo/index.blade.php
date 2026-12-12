<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catálogo de ArteLocal: piezas de artesanos y comercio de proximidad, hechas a mano en Andalucía.">
    <title>Catálogo — ArteLocal</title>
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
                <a href="{{ route('catalogo.index') }}" aria-current="page" aria-current="page" class="enlace-nav enlace-nav-activo whitespace-nowrap rounded-md py-1 font-semibold text-terracota transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Catálogo</a>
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

    @if (session('mensaje'))
        <p class="border-b border-arena bg-oliva-suave px-5 py-3 text-center font-medium text-oliva-oscuro" role="status">{{ session('mensaje') }}</p>
    @endif

    @if (session('aviso'))
        <p class="border-b border-arena bg-terracota-suave px-5 py-3 text-center font-medium text-terracota-oscuro" role="status">{{ session('aviso') }}</p>
    @endif

    <main class="flex-1">
        <section class="relative overflow-hidden bg-gradient-to-b from-crema via-crema/70 to-white">
            <div class="patron-puntos absolute inset-y-0 right-0 hidden w-2/5 opacity-60 lg:block" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-[90rem] px-4 pt-14 pb-10 sm:px-8 lg:px-10 lg:pt-20">
                <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                    <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                    Catálogo
                </p>
                <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">{{ $categoriaActiva?->nombre ?? 'Piezas con historia, cerca de casa' }}</h1>
                <p class="mt-4 max-w-2xl text-lg leading-relaxed text-tinta/70">{{ $categoriaActiva?->descripcion ?? 'Productos de pequeños talleres andaluces, hechos a mano y vendidos sin intermediarios abusivos. Elige un oficio o mira la tienda entera.' }}</p>
                <p class="mt-3 text-base font-medium text-tinta/65" aria-live="polite">
                    {{ $productos->count() }} {{ $productos->count() === 1 ? 'producto encontrado' : 'productos encontrados' }}@if ($buscar !== '') para «{{ $buscar }}»@endif{{ $categoriaActiva !== null ? ' en '.$categoriaActiva->nombre : ' en el catálogo' }}
                </p>

                <form method="GET" action="{{ route('catalogo.index') }}" class="mt-8 flex flex-col gap-3 rounded-3xl border border-arena bg-white/85 p-3 shadow-sm backdrop-blur sm:flex-row sm:items-end sm:p-4" role="search">
                    @if ($categoriaActiva !== null)
                        <input type="hidden" name="categoria" value="{{ $categoriaActiva->slug }}">
                    @endif
                    <div class="min-w-0 flex-1">
                        <label for="buscar" class="mb-1.5 block text-sm font-bold text-tinta/75">Buscar en el catálogo</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-terracota" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" placeholder="Cuenco, lavanda, joyería…" autocomplete="off" class="min-h-12 w-full rounded-full border border-arena bg-white pr-4 pl-12 text-base text-tinta placeholder:text-tinta/45 focus:border-terracota focus:ring-4 focus:ring-terracota/15 focus:outline-none">
                        </div>
                    </div>
                    <div class="sm:w-56">
                        <label for="orden" class="mb-1.5 block text-sm font-bold text-tinta/75">Ordenar por</label>
                        <select id="orden" name="orden" class="min-h-12 w-full rounded-full border border-arena bg-white px-4 text-base font-medium text-tinta focus:border-terracota focus:ring-4 focus:ring-terracota/15 focus:outline-none">
                            <option value="relevancia" @selected($orden === 'relevancia')>Relevancia</option>
                            <option value="nombre" @selected($orden === 'nombre')>Nombre A-Z</option>
                            <option value="precio-menor" @selected($orden === 'precio-menor')>Precio: menor a mayor</option>
                            <option value="precio-mayor" @selected($orden === 'precio-mayor')>Precio: mayor a menor</option>
                        </select>
                    </div>
                    <button type="submit" class="boton-principal min-h-12 rounded-full px-6 text-base font-bold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Buscar</button>
                    @if ($buscar !== '' || $orden !== 'relevancia' || $categoriaActiva !== null)
                        <a href="{{ route('catalogo.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full px-4 text-base font-bold text-terracota underline decoration-terracota/40 underline-offset-4 transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Limpiar</a>
                    @endif
                </form>

                <nav class="mt-9 flex flex-wrap gap-2.5" aria-label="Filtrar por categoría">
                    <a href="{{ route('catalogo.index', array_filter(['buscar' => $buscar, 'orden' => $orden !== 'relevancia' ? $orden : null])) }}" @if ($categoriaActiva === null) aria-current="page" @endif class="inline-flex min-h-11 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota {{ $categoriaActiva === null ? 'bg-gradient-to-br from-terracota-claro to-terracota text-white shadow-md shadow-terracota/30' : 'bg-white text-tinta/75 ring-1 ring-arena hover:text-terracota hover:ring-terracota/40' }}">Todas</a>
                    @foreach ($categorias as $categoria)
                        <a href="{{ route('catalogo.index', array_merge(['categoria' => $categoria->slug], array_filter(['buscar' => $buscar, 'orden' => $orden !== 'relevancia' ? $orden : null]))) }}" @if ($categoriaActiva?->id === $categoria->id) aria-current="page" @endif class="inline-flex min-h-11 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota {{ $categoriaActiva?->id === $categoria->id ? 'bg-gradient-to-br from-terracota-claro to-terracota text-white shadow-md shadow-terracota/30' : 'bg-white text-tinta/75 ring-1 ring-arena hover:text-terracota hover:ring-terracota/40' }}">{{ $categoria->nombre }}</a>
                    @endforeach
                </nav>
            </div>
        </section>

        <section class="bg-gradient-to-b from-white to-crema/60">
            <div class="mx-auto max-w-[90rem] px-4 pb-24 sm:px-8 lg:px-10">
                @if ($productos->isEmpty())
                    <div class="rounded-3xl border border-dashed border-arena bg-crema/60 px-6 py-16 text-center">
                        @if ($buscar !== '')
                            <p class="font-titulares text-2xl font-semibold">Sin resultados para «{{ $buscar }}»</p>
                            <p class="mx-auto mt-3 max-w-md text-base leading-relaxed text-tinta/70">Prueba con otra palabra o limpia la búsqueda para ver todas las piezas de la tienda.</p>
                        @else
                            <p class="font-titulares text-2xl font-semibold">Todavía no hay piezas aquí</p>
                            <p class="mx-auto mt-3 max-w-md leading-relaxed text-tinta/70">Esta categoría está esperando a sus artesanos. Mientras tanto, date una vuelta por el resto de la tienda.</p>
                        @endif
                        <a href="{{ route('catalogo.index') }}" class="mt-7 inline-block boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Limpiar y ver todo el catálogo</a>
                    </div>
                @else
                    @php
                        $iconos = [
                            'ceramica' => '<path d="M9 3h6M10 3c0 3-3 4-3 8a5 5 0 0 0 10 0c0-4-3-5-3-8"/><path d="M7 21h10"/>',
                            'textil' => '<path d="M4 6c3-2 5 2 8 0s5 2 8 0M4 12c3-2 5 2 8 0s5 2 8 0M4 18c3-2 5 2 8 0s5 2 8 0"/>',
                            'madera' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4"/>',
                            'cosmetica-natural' => '<path d="M5 19C5 10 11 4 20 4c0 9-6 15-15 15Z"/><path d="M5 19c3-6 7-10 12-12"/>',
                            'alimentacion-artesana' => '<path d="M8 3h8M9 3v4l-2 3v11h10V10l-2-3V3"/><path d="M7 14h10"/>',
                            'joyeria' => '<path d="m12 3 5 6-5 12L7 9l5-6Z"/><path d="M7 9h10M12 3 9.5 9 12 21l2.5-12L12 3"/>',
                        ];
                        $tonos = [
                            'ceramica' => 'terracota',
                            'textil' => 'oliva',
                            'madera' => 'terracota',
                            'cosmetica-natural' => 'oliva',
                            'alimentacion-artesana' => 'terracota',
                            'joyeria' => 'oliva',
                        ];
                    @endphp
                    <div class="grid gap-5 min-[480px]:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
                        @foreach ($productos as $producto)
                            <article data-revelar class="group flex flex-col tarjeta-moderna overflow-hidden rounded-3xl border border-arena bg-white transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)]">
                                <a href="{{ route('producto.mostrar', $producto) }}" class="patron-puntos-suave relative block aspect-[4/3] overflow-hidden bg-gradient-to-b from-crema to-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="Ver la ficha de {{ $producto->nombre }}">
                                    @if ($producto->imagen)
                                        <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-500 ease-out group-hover:scale-110">
                                    @else
                                        <span class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
                                            <span class="flex h-24 w-24 items-center justify-center rounded-t-full rounded-b-3xl {{ ($tonos[$producto->categoria->slug] ?? 'terracota') === 'oliva' ? 'bg-oliva' : 'bg-terracota' }} text-white shadow-md transition duration-300 group-hover:scale-105">
                                                <svg class="h-11 w-11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{!! $iconos[$producto->categoria->slug] ?? '' !!}</svg>
                                            </span>
                                        </span>
                                    @endif
                                    @if ($producto->existencias === 0)
                                        <span class="absolute top-4 right-4 z-10 rounded-full bg-tinta/85 px-3 py-1 text-xs font-bold text-white">Agotado</span>
                                    @elseif ($producto->existencias <= 3)
                                        <span class="absolute top-4 right-4 z-10 rounded-full bg-terracota px-3 py-1 text-xs font-bold text-white shadow-sm">Últimas unidades</span>
                                    @else
                                        <span class="absolute top-4 right-4 z-10 rounded-full bg-oliva-suave/95 px-3 py-1 text-xs font-bold text-oliva-oscuro shadow-sm ring-1 ring-oliva/25 backdrop-blur">En stock</span>
                                    @endif
                                </a>
                                <div class="flex flex-1 flex-col p-5 sm:p-6">
                                    <p class="text-xs font-bold tracking-widest {{ ($tonos[$producto->categoria->slug] ?? 'terracota') === 'oliva' ? 'text-oliva' : 'text-terracota' }} uppercase">{{ $producto->categoria->nombre }}</p>
                                    <h2 class="mt-2 font-titulares text-xl leading-snug font-semibold"><a href="{{ route('producto.mostrar', $producto) }}" class="rounded-md transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $producto->nombre }}</a></h2>
                                    @if ($producto->tienda)
                                        <a href="{{ route('tienda.mostrar', $producto->tienda->slug) }}" class="mt-2.5 inline-flex max-w-full items-center gap-2 self-start rounded-full bg-oliva-suave px-3 py-1.5 text-sm font-semibold text-oliva-oscuro ring-1 ring-oliva/25 transition hover:bg-oliva hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva" aria-label="Ver la tienda {{ $producto->tienda->nombre }}">
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10v10h16V10M3 6l1.5-3h15L21 6a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0Z"/><path d="M9 20v-6h6v6"/></svg>
                                            <span class="truncate">{{ $producto->tienda->nombre }}@if ($producto->tienda->localidad) · {{ $producto->tienda->localidad }}@endif</span>
                                        </a>
                                    @endif
                                    <p class="mt-2 line-clamp-3 leading-relaxed text-tinta/70">{{ $producto->descripcion }}</p>
                                    <div class="mt-auto flex items-end justify-between gap-3 pt-6">
                                        <p class="font-titulares text-2xl font-bold text-terracota-oscuro">{{ $producto->precio_formateado }}</p>
                                        <p class="text-sm font-medium text-tinta/55">{{ $producto->existencias === 0 ? 'Sin existencias' : $producto->existencias.' en el taller' }}</p>
                                    </div>
                                    @if ($producto->existencias > 0 && (auth()->guest() || auth()->user()->esCliente()))
                                        <form method="POST" action="{{ route('carrito.anadir', $producto) }}" class="mt-5">
                                            @csrf
                                            <button type="submit" class="w-full boton-principal rounded-full px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-px hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Añadir al carrito</button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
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
