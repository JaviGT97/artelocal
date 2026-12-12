<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Ficha de producto de ArteLocal: pieza artesana hecha a mano en Andalucía.">
    <title>{{ $producto->nombre }} — ArteLocal</title>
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
        <section class="bg-gradient-to-b from-crema via-crema/70 to-white">
            <div class="mx-auto max-w-[90rem] px-4 pt-10 pb-20 sm:px-8 lg:px-10 lg:pt-14">
                <nav aria-label="Migas de pan">
                    <ol class="flex flex-wrap items-center gap-2 text-sm font-medium text-tinta/60">
                        <li><a href="/" class="rounded-md transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Inicio</a></li>
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('catalogo.index') }}" class="rounded-md transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Catálogo</a></li>
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('catalogo.index', ['categoria' => $producto->categoria->slug]) }}" class="rounded-md transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $producto->categoria->nombre }}</a></li>
                        <li aria-hidden="true">/</li>
                        <li aria-current="page" class="font-semibold text-tinta">{{ $producto->nombre }}</li>
                    </ol>
                </nav>

                <div class="mt-8 grid items-start gap-8 md:grid-cols-2 lg:mt-10 lg:gap-14">
                    <div class="patron-puntos-suave relative aspect-[4/3] overflow-hidden rounded-[2rem] border border-arena bg-gradient-to-b from-crema to-white shadow-[0_28px_54px_-26px_rgb(140_59_26/0.5)] ring-1 ring-arena">
                        @if ($producto->imagen)
                            <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <span class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
                                <span class="flex h-32 w-32 items-center justify-center rounded-t-full rounded-b-3xl bg-terracota font-titulares text-5xl font-bold text-white shadow-md">A</span>
                            </span>
                        @endif
                        @if ($producto->existencias === 0)
                            <span class="absolute top-4 right-4 z-10 rounded-full bg-tinta/85 px-3 py-1 text-xs font-bold text-white">Agotado</span>
                        @elseif ($producto->existencias <= 3)
                            <span class="absolute top-4 right-4 z-10 rounded-full bg-terracota px-3 py-1 text-xs font-bold text-white shadow-sm">Últimas unidades</span>
                        @else
                            <span class="absolute top-4 right-4 z-10 rounded-full bg-oliva-suave px-3 py-1 text-xs font-bold text-oliva-oscuro ring-1 ring-oliva/25">En stock</span>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs font-bold tracking-widest text-terracota uppercase">
                            <a href="{{ route('catalogo.index', ['categoria' => $producto->categoria->slug]) }}" class="rounded-md transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $producto->categoria->nombre }}</a>
                        </p>
                        <h1 class="mt-3 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">{{ $producto->nombre }}</h1>
                        <p class="mt-5 text-lg leading-relaxed text-tinta/75">{{ $producto->descripcion }}</p>
                        @if ($producto->tienda)
                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-arena bg-crema/70 p-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-t-full rounded-b-xl bg-oliva font-titulares text-lg font-bold text-white" aria-hidden="true">{{ mb_strtoupper(mb_substr($producto->tienda->nombre, 0, 1)) }}</span>
                                    <div>
                                        <p class="text-xs font-bold tracking-widest text-tinta/55 uppercase">Vendido por</p>
                                        <p class="font-titulares text-lg leading-tight font-semibold">{{ $producto->tienda->nombre }}@if ($producto->tienda->localidad)<span class="text-sm font-medium text-tinta/60"> · {{ $producto->tienda->localidad }}</span>@endif</p>
                                    </div>
                                </div>
                                <a href="{{ route('tienda.mostrar', $producto->tienda->slug) }}" class="inline-flex min-h-11 items-center rounded-full border-2 border-oliva bg-white px-5 py-2 text-sm font-semibold text-oliva transition hover:bg-oliva hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">Ver la tienda</a>
                            </div>
                        @endif
                        <p class="texto-degradado mt-7 font-titulares text-5xl font-bold">{{ $producto->precio_formateado }}</p>
                        <p class="mt-2 text-sm font-medium text-tinta/60">
                            @if ($producto->existencias === 0)
                                Sin existencias ahora mismo en el taller.
                            @elseif ($producto->existencias <= 3)
                                Últimas unidades: quedan {{ $producto->existencias }} en el taller.
                            @else
                                En stock: {{ $producto->existencias }} unidades en el taller.
                            @endif
                        </p>

                        @if ($producto->existencias > 0 && (auth()->guest() || auth()->user()->esCliente()))
                            <form method="POST" action="{{ route('carrito.anadir', $producto) }}" class="mt-8 flex flex-wrap items-end gap-4">
                                @csrf
                                <div>
                                    <label for="cantidad" class="text-sm font-semibold">Cantidad</label>
                                    <select id="cantidad" name="cantidad" class="mt-2 block min-h-11 w-full campo-formulario rounded-full border border-arena bg-white px-4 py-3 text-base font-semibold sm:w-auto sm:text-sm focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota">
                                        @for ($unidad = 1; $unidad <= $producto->existencias; $unidad++)
                                            <option value="{{ $unidad }}">{{ $unidad }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <button type="submit" class="boton-principal rounded-full px-7 py-3.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Añadir al carrito</button>
                            </form>
                            @error('cantidad')
                                <p class="mt-3 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                            @enderror
                        @elseif (auth()->guest() || auth()->user()->esCliente())
                            <button type="button" disabled class="mt-8 cursor-not-allowed rounded-full bg-arena px-7 py-3.5 font-semibold text-tinta/50">Añadir al carrito</button>
                            <p class="mt-3 text-sm font-medium text-tinta/60">Esta pieza está agotada. Echa un vistazo a las relacionadas, que son del mismo oficio.</p>
                        @endif

                        <p class="mt-8 border-t border-arena pt-6 leading-relaxed text-tinta/70">Hecho a mano en un taller de proximidad. IVA incluido; el envío se calculará al finalizar la compra.</p>
                    </div>
                </div>

                @if ($relacionados->isNotEmpty())
                    <section class="mt-20" aria-labelledby="relacionados">
                        <h2 id="relacionados" class="font-titulares text-3xl font-bold tracking-tight">También te puede gustar</h2>
                        <p class="mt-2 text-tinta/70">Otras piezas de {{ $producto->categoria->nombre }} del catálogo.</p>
                        <div class="mt-8 grid gap-5 min-[480px]:grid-cols-2 lg:grid-cols-3">
                            @foreach ($relacionados as $relacionado)
                                <article data-revelar class="group flex flex-col tarjeta-moderna overflow-hidden rounded-3xl border border-arena bg-white transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-20px_rgb(140_59_26/0.4)]">
                                    <a href="{{ route('producto.mostrar', $relacionado) }}" class="patron-puntos-suave relative block aspect-[4/3] overflow-hidden bg-gradient-to-b from-crema to-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="Ver la ficha de {{ $relacionado->nombre }}">
                                        @if ($relacionado->imagen)
                                            <img src="{{ asset($relacionado->imagen) }}" alt="{{ $relacionado->nombre }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-500 ease-out group-hover:scale-110">
                                        @else
                                            <span class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
                                                <span class="flex h-24 w-24 items-center justify-center rounded-t-full rounded-b-3xl bg-oliva font-titulares text-4xl font-bold text-white shadow-md">A</span>
                                            </span>
                                        @endif
                                        @if ($relacionado->existencias === 0)
                                            <span class="absolute top-4 right-4 z-10 rounded-full bg-tinta/85 px-3 py-1 text-xs font-bold text-white">Agotado</span>
                                        @elseif ($relacionado->existencias <= 3)
                                            <span class="absolute top-4 right-4 z-10 rounded-full bg-terracota px-3 py-1 text-xs font-bold text-white shadow-sm">Últimas unidades</span>
                                        @else
                                            <span class="absolute top-4 right-4 z-10 rounded-full bg-oliva-suave px-3 py-1 text-xs font-bold text-oliva-oscuro ring-1 ring-oliva/25">En stock</span>
                                        @endif
                                    </a>
                                    <div class="flex flex-1 flex-col p-5 sm:p-6">
                                        <p class="text-xs font-bold tracking-widest text-terracota uppercase">{{ $relacionado->categoria->nombre }}</p>
                                        <h3 class="mt-2 font-titulares text-xl leading-snug font-semibold"><a href="{{ route('producto.mostrar', $relacionado) }}" class="rounded-md transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $relacionado->nombre }}</a></h3>
                                        <div class="mt-auto flex items-end justify-between gap-3 pt-6">
                                            <p class="font-titulares text-2xl font-bold">{{ $relacionado->precio_formateado }}</p>
                                            <p class="text-sm font-medium text-tinta/55">{{ $relacionado->existencias === 0 ? 'Sin existencias' : $relacionado->existencias.' en el taller' }}</p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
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
