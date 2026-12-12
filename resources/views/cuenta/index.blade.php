<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tu cuenta en ArteLocal: tus datos y tus pedidos.">
    <title>Mi cuenta — ArteLocal</title>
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
            @php
                $etiquetaRol = match ($usuario->rol) {
                    'administrador' => 'Administrador',
                    'artesano' => 'Artesano',
                    default => 'Cliente',
                };
            @endphp

            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                Mi cuenta
            </p>
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Hola, {{ $usuario->name }}</h1>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-tinta/70">Este es tu rincón en ArteLocal. Desde aquí seguirás tus pedidos y cuidarás tus datos.</p>

            @if (session('mensaje'))
                <p class="mt-7 max-w-2xl rounded-2xl bg-oliva-suave px-4 py-3 font-medium text-oliva-oscuro" role="status">{{ session('mensaje') }}</p>
            @endif

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:mt-10 lg:grid-cols-3">
                <section data-revelar class="tarjeta-moderna rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-7" aria-labelledby="titulo-datos">
                    <h2 id="titulo-datos" class="font-titulares text-2xl font-semibold">Mis datos</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div>
                            <dt class="font-semibold tracking-wide text-tinta/55 uppercase">Nombre</dt>
                            <dd class="mt-1 text-base font-medium">{{ $usuario->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold tracking-wide text-tinta/55 uppercase">Correo electrónico</dt>
                            <dd class="mt-1 text-base font-medium break-all">{{ $usuario->email }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold tracking-wide text-tinta/55 uppercase">Tipo de cuenta</dt>
                            <dd class="mt-1"><span class="inline-block rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ $etiquetaRol }}</span></dd>
                        </div>
                    </dl>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <a href="{{ route('cuenta.perfil') }}" class="inline-flex min-h-11 items-center justify-center boton-principal rounded-full px-5 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota max-sm:w-full">Editar mi perfil</a>
                        <a href="{{ route('cuenta.direcciones.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-arena bg-white px-5 py-2.5 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota max-sm:w-full">Mis direcciones</a>
                    </div>
                </section>

                @if ($usuario->esAdministrador())
                    <section data-revelar class="tarjeta-moderna rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-7" aria-labelledby="titulo-administracion">
                        <h2 id="titulo-administracion" class="font-titulares text-2xl font-semibold">Administración</h2>
                        <p class="mt-5 leading-relaxed text-tinta/70">Gestiona productos, categorías y usuarios de la tienda desde el panel.</p>
                        <a href="{{ route('administracion.resumen') }}" class="mt-6 inline-block boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ir al panel</a>
                    </section>
                @endif

                @if ($usuario->tienda)
                    <section data-revelar class="tarjeta-moderna rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-7" aria-labelledby="titulo-mi-tienda">
                        <h2 id="titulo-mi-tienda" class="font-titulares text-2xl font-semibold">Mi tienda</h2>
                        <p class="mt-5 leading-relaxed text-tinta/70">{{ $usuario->tienda->nombre }} · Plan {{ $usuario->tienda->plan_formateado }}. Gestiona tus productos y tu escaparate.</p>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('mi-tienda.resumen') }}" class="inline-flex min-h-11 items-center justify-center boton-principal rounded-full px-5 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota max-sm:w-full">Ir a mi tienda</a>
                            <a href="{{ route('tienda.mostrar', $usuario->tienda->slug) }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-arena bg-white px-5 py-2.5 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota max-sm:w-full">Ver página pública</a>
                        </div>
                    </section>
                @elseif (! $usuario->esAdministrador())
                    <section data-revelar class="tarjeta-moderna rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-7" aria-labelledby="titulo-crear-tienda">
                        <h2 id="titulo-crear-tienda" class="font-titulares text-2xl font-semibold">Vende en ArteLocal</h2>
                        <p class="mt-5 leading-relaxed text-tinta/70">Crea tu tienda con el plan Semilla y sube hasta 10 productos sin coste.</p>
                        <a href="{{ route('mi-tienda.crear') }}" class="mt-6 inline-block boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear mi tienda</a>
                    </section>
                @endif

                @if ($usuario->esCliente())
                <section data-revelar class="tarjeta-moderna rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-7" aria-labelledby="titulo-pedidos">
                    <h2 id="titulo-pedidos" class="font-titulares text-2xl font-semibold">Mis pedidos</h2>
                    <p class="mt-5 leading-relaxed text-tinta/70">Todavía no tienes pedidos. El pago en línea llegará en un próximo paso; cuando compres tu primera pieza, podrás seguirla desde aquí.</p>
                    <a href="{{ route('catalogo.index') }}" class="mt-6 inline-block boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver el catálogo</a>
                </section>
                @endif

                <section data-revelar class="tarjeta-moderna rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-7" aria-labelledby="titulo-sesion">
                    <h2 id="titulo-sesion" class="font-titulares text-2xl font-semibold">Sesión</h2>
                    <p class="mt-5 leading-relaxed text-tinta/70">Si has terminado por hoy, cierra sesión para dejar tu cuenta protegida.</p>
                    <form method="POST" action="{{ route('salir') }}" class="mt-6">
                        @csrf
                        <button type="submit" class="inline-flex min-h-11 items-center justify-center boton-secundario rounded-full border-2 border-oliva bg-white px-6 py-3 max-sm:w-full font-semibold text-oliva transition hover:-translate-y-0.5 hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">Cerrar sesión</button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <footer class="border-t border-arena bg-white">
        <div class="mx-auto flex max-w-[90rem] flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-tinta/65 sm:flex-row sm:px-8 lg:px-10">
            <p><span class="font-titulares text-lg font-bold text-tinta">Arte<span class="text-terracota">Local</span></span> · Del taller a tu casa, desde Andalucía. <span class="text-tinta/50">© 2026</span></p>
            <nav class="flex flex-wrap justify-center gap-x-6 gap-y-2" aria-label="Enlaces legales">
                <a href="{{ route('aviso-legal') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Aviso legal</a>
                <a href="{{ route('privacidad') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Privacidad</a>
                <a href="{{ route('terminos') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Términos</a>
                <a href="{{ route('cookies') }}" class="enlace-pie inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cookies</a>
            </nav>
        </div>
    </footer>
    @include('componentes.banner-cookies')
</body>
</html>
