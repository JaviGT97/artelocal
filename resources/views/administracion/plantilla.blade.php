<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('titulo', 'Administración') — ArteLocal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col overflow-x-clip bg-white font-texto text-base text-tinta antialiased">
    <div id="app"></div>
    <header data-cabecera class="cabecera-principal sticky top-0 z-40 border-b border-arena/80 bg-white/80 shadow-[0_1px_12px_rgb(34_28_21/0.04)] backdrop-blur-xl">
        <div class="mx-auto flex max-w-[90rem] flex-wrap items-center justify-between gap-3 px-4 py-3.5 sm:px-8 lg:px-10">
            <a href="{{ route('administracion.resumen') }}" class="group flex shrink-0 items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="ArteLocal, administración">
                <span class="flex h-10 w-10 items-center justify-center rounded-t-full rounded-b-xl bg-gradient-to-b from-terracota-claro to-terracota font-titulares text-xl font-bold text-white shadow-md shadow-terracota/30" aria-hidden="true">A</span>
                <span class="font-titulares text-xl font-bold tracking-tight sm:text-2xl">Arte<span class="text-terracota">Local</span> <span class="text-base font-semibold text-tinta/60">Administración</span></span>
            </a>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/" class="inline-flex min-h-11 items-center whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Ver tienda</a>
                <a href="{{ route('cuenta') }}" class="inline-flex min-h-11 items-center whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:bg-crema hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Mi cuenta</a>
                <form method="POST" action="{{ route('salir') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center whitespace-nowrap boton-secundario rounded-full border-2 border-oliva bg-white px-4 py-2 text-sm font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva sm:px-5">Salir</button>
                </form>
            </div>
        </div>
        <nav class="border-t border-arena/60" aria-label="Navegación de administración">
            <div class="mx-auto flex max-w-[90rem] gap-1 overflow-x-auto px-4 py-2 sm:px-8 lg:px-10">
                <a href="{{ route('administracion.resumen') }}" @if (request()->routeIs('administracion.resumen')) aria-current="page" @endif class="inline-flex min-h-11 shrink-0 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota {{ request()->routeIs('administracion.resumen') ? 'bg-terracota text-white shadow-md shadow-terracota/25' : 'text-tinta/75 hover:bg-crema hover:text-terracota' }}">Resumen</a>
                <a href="{{ route('administracion.productos.index') }}" @if (request()->routeIs('administracion.productos.*')) aria-current="page" @endif class="inline-flex min-h-11 shrink-0 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota {{ request()->routeIs('administracion.productos.*') ? 'bg-terracota text-white shadow-md shadow-terracota/25' : 'text-tinta/75 hover:bg-crema hover:text-terracota' }}">Productos</a>
                <a href="{{ route('administracion.categorias.index') }}" @if (request()->routeIs('administracion.categorias.*')) aria-current="page" @endif class="inline-flex min-h-11 shrink-0 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota {{ request()->routeIs('administracion.categorias.*') ? 'bg-terracota text-white shadow-md shadow-terracota/25' : 'text-tinta/75 hover:bg-crema hover:text-terracota' }}">Categorías</a>
                <a href="{{ route('administracion.usuarios.index') }}" @if (request()->routeIs('administracion.usuarios.*')) aria-current="page" @endif class="inline-flex min-h-11 shrink-0 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota {{ request()->routeIs('administracion.usuarios.*') ? 'bg-terracota text-white shadow-md shadow-terracota/25' : 'text-tinta/75 hover:bg-crema hover:text-terracota' }}">Usuarios</a>
                <a href="{{ route('administracion.tiendas.index') }}" @if (request()->routeIs('administracion.tiendas.*')) aria-current="page" @endif class="inline-flex min-h-11 shrink-0 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota {{ request()->routeIs('administracion.tiendas.*') ? 'bg-terracota text-white shadow-md shadow-terracota/25' : 'text-tinta/75 hover:bg-crema hover:text-terracota' }}">Tiendas</a>
                <a href="{{ route('administracion.registros.index') }}" @if (request()->routeIs('administracion.registros.*')) aria-current="page" @endif class="inline-flex min-h-11 shrink-0 items-center rounded-full px-4 py-2 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota {{ request()->routeIs('administracion.registros.*') ? 'bg-terracota text-white shadow-md shadow-terracota/25' : 'text-tinta/75 hover:bg-crema hover:text-terracota' }}">Registros</a>
            </div>
        </nav>
    </header>

    <main class="relative flex-1 bg-gradient-to-b from-crema via-crema/70 to-white">
        <div class="relative mx-auto max-w-[90rem] px-4 py-10 sm:px-8 sm:py-14 lg:px-10">
            @if (session('mensaje'))
                <p class="mb-7 max-w-3xl rounded-2xl bg-oliva-suave px-4 py-3 font-medium text-oliva-oscuro" role="status">{{ session('mensaje') }}</p>
            @endif
            @if (session('error'))
                <p class="mb-7 max-w-3xl rounded-2xl bg-terracota-suave px-4 py-3 font-medium text-terracota-oscuro" role="alert">{{ session('error') }}</p>
            @endif
            @yield('contenido')
        </div>
    </main>

    <footer class="border-t border-arena bg-white">
        <div class="mx-auto flex max-w-[90rem] flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-tinta/65 sm:flex-row sm:px-8 lg:px-10">
            <p><span class="font-titulares text-lg font-bold text-tinta">Arte<span class="text-terracota">Local</span></span> · Panel de administración. <span class="text-tinta/50">© 2026</span></p>
            <nav class="flex flex-wrap justify-center gap-x-6 gap-y-2" aria-label="Enlaces legales">
                <a href="{{ route('aviso-legal') }}" class="inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Aviso legal</a>
                <a href="{{ route('privacidad') }}" class="inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Privacidad</a>
                <a href="{{ route('terminos') }}" class="inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Términos</a>
                <a href="{{ route('cookies') }}" class="inline-flex min-h-11 items-center rounded-md px-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cookies</a>
            </nav>
        </div>
    </footer>
    @include('componentes.banner-cookies')
</body>
</html>
