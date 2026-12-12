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
<body class="flex min-h-screen flex-col bg-white font-texto text-tinta antialiased">
    <div id="app"></div>

    <header class="sticky top-0 z-40 border-b border-arena/80 bg-white/90 shadow-[0_1px_12px_rgb(34_28_21/0.04)] backdrop-blur">
        <div class="mx-auto flex max-w-[90rem] items-center justify-between gap-4 px-6 py-3.5 sm:px-8 lg:px-10">
            <a href="/" class="flex shrink-0 items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="ArteLocal, ir al inicio">
                <span class="flex h-10 w-10 items-center justify-center rounded-t-full rounded-b-xl bg-gradient-to-b from-terracota-claro to-terracota font-titulares text-xl font-bold text-white shadow-sm" aria-hidden="true">A</span>
                <span class="font-titulares text-2xl font-bold tracking-tight">Arte<span class="text-terracota">Local</span></span>
            </a>
            <nav class="hidden items-center gap-5 text-sm font-medium lg:flex xl:gap-8" aria-label="Navegación principal">
                <a href="/" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Inicio</a>
                <a href="/#categorias" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Categorías</a>
                <a href="{{ route('catalogo.index') }}" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Catálogo</a>
                <a href="/#artesanos" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Para artesanos</a>
                <a href="/#planes" class="enlace-nav whitespace-nowrap rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Planes</a>
            </nav>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('carrito.index') }}" class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Carrito
                    @if (array_sum(session('carrito', [])) > 0)
                        <span class="ml-1.5 inline-flex min-w-6 items-center justify-center rounded-full bg-terracota px-1.5 py-0.5 text-xs font-bold text-white">{{ array_sum(session('carrito', [])) }}</span>
                    @endif
                </a>
                @guest
                    <a href="{{ route('acceso') }}" class="whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Acceder</a>
                    <a href="{{ route('registro') }}" class="hidden whitespace-nowrap rounded-full border-2 border-oliva bg-white px-4 py-2 text-sm font-semibold text-oliva transition hover:-translate-y-px hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva sm:inline-block sm:px-5">Registrarse</a>
                @endguest
                @auth
                    <a href="{{ route('cuenta') }}" class="whitespace-nowrap rounded-full px-3 py-2.5 text-sm font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-4">Mi cuenta</a>
                    <form method="POST" action="{{ route('salir') }}">
                        @csrf
                        <button type="submit" class="whitespace-nowrap rounded-full border-2 border-oliva bg-white px-4 py-2 text-sm font-semibold text-oliva transition hover:-translate-y-px hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva sm:px-5">Salir</button>
                    </form>
                @endauth
                <a href="/#artesanos" class="hidden whitespace-nowrap rounded-full bg-terracota px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-px hover:bg-terracota-oscuro hover:shadow focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota xl:inline-block xl:px-5">Vender en ArteLocal</a>
            </div>
        </div>
    </header>

    <main class="relative flex-1 overflow-hidden bg-gradient-to-b from-crema via-crema/70 to-white">
        <div class="patron-puntos absolute inset-y-0 right-0 hidden w-2/5 opacity-60 lg:block" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-[90rem] px-6 py-14 sm:px-8 lg:px-10 lg:py-20">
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

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <section class="rounded-3xl border border-arena bg-white p-7 shadow-sm" aria-labelledby="titulo-datos">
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
                    <p class="mt-6 text-sm leading-relaxed text-tinta/60">Editar tus datos y direcciones llegará en un próximo paso.</p>
                </section>

                <section class="rounded-3xl border border-arena bg-white p-7 shadow-sm" aria-labelledby="titulo-pedidos">
                    <h2 id="titulo-pedidos" class="font-titulares text-2xl font-semibold">Mis pedidos</h2>
                    <p class="mt-5 leading-relaxed text-tinta/70">Todavía no tienes pedidos. Cuando compres tu primera pieza, podrás seguirla desde aquí.</p>
                    <a href="{{ route('catalogo.index') }}" class="mt-6 inline-block rounded-full bg-terracota px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver el catálogo</a>
                </section>

                <section class="rounded-3xl border border-arena bg-white p-7 shadow-sm" aria-labelledby="titulo-sesion">
                    <h2 id="titulo-sesion" class="font-titulares text-2xl font-semibold">Sesión</h2>
                    <p class="mt-5 leading-relaxed text-tinta/70">Si has terminado por hoy, cierra sesión para dejar tu cuenta protegida.</p>
                    <form method="POST" action="{{ route('salir') }}" class="mt-6">
                        @csrf
                        <button type="submit" class="rounded-full border-2 border-oliva bg-white px-6 py-3 font-semibold text-oliva transition hover:-translate-y-0.5 hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">Cerrar sesión</button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <footer class="border-t border-arena bg-white">
        <div class="mx-auto flex max-w-[90rem] flex-col items-center justify-between gap-4 px-6 py-8 text-sm text-tinta/65 sm:flex-row sm:px-8 lg:px-10">
            <p><span class="font-titulares text-lg font-bold text-tinta">Arte<span class="text-terracota">Local</span></span> · Del taller a tu casa, desde Andalucía. <span class="text-tinta/50">© 2026</span></p>
            <nav class="flex flex-wrap justify-center gap-x-6 gap-y-2" aria-label="Enlaces legales">
                <a href="#" class="transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Aviso legal</a>
                <a href="#" class="transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Privacidad</a>
                <a href="#" class="transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Términos</a>
                <a href="#" class="transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cookies</a>
            </nav>
        </div>
    </footer>
</body>
</html>
