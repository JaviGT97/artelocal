<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Crea tu cuenta en ArteLocal para comprar a artesanos y comercio de proximidad.">
    <title>Crear cuenta — ArteLocal</title>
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
            <div class="mx-auto max-w-md rounded-[2rem] border border-arena bg-white p-7 shadow-[0_24px_50px_-24px_rgb(140_59_26/0.4)] sm:p-9">
                <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                    <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                    Tu cuenta
                </p>
                <h1 class="mt-4 font-titulares text-3xl font-bold tracking-tight sm:text-4xl">Crea tu cuenta</h1>
                <p class="mt-3 leading-relaxed text-tinta/70">Compra piezas con historia directamente a quien las hace. Tardas un minuto.</p>

                <form method="POST" action="{{ route('registro') }}" class="mt-8 space-y-5" novalidate>
                    @csrf
                    <div>
                        <label for="nombre" class="block text-sm font-semibold text-tinta">Nombre</label>
                        <input id="nombre" name="nombre" type="text" autocomplete="name" required value="{{ old('nombre') }}" class="mt-2 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-tinta shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('nombre') border-red-400 @enderror">
                        @error('nombre')
                            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-tinta">Correo electrónico</label>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="mt-2 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-tinta shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('email') border-red-400 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="contrasena" class="block text-sm font-semibold text-tinta">Contraseña</label>
                        <input id="contrasena" name="contrasena" type="password" autocomplete="new-password" required aria-describedby="contrasena-ayuda" class="mt-2 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-tinta shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('contrasena') border-red-400 @enderror">
                        @error('contrasena')
                            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                        <p id="contrasena-ayuda" class="mt-1.5 text-xs text-tinta/55">Al menos 8 caracteres.</p>
                    </div>
                    <div>
                        <label for="contrasena_confirmation" class="block text-sm font-semibold text-tinta">Repite la contraseña</label>
                        <input id="contrasena_confirmation" name="contrasena_confirmation" type="password" autocomplete="new-password" required class="mt-2 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-tinta shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('contrasena_confirmation') border-red-400 @enderror">
                        @error('contrasena_confirmation')
                            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full rounded-full bg-terracota px-7 py-3.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 hover:bg-terracota-oscuro hover:shadow-lg hover:shadow-terracota/25 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear cuenta</button>
                </form>

                <p class="mt-7 text-center text-sm text-tinta/70">¿Ya tienes cuenta? <a href="{{ route('acceso') }}" class="font-semibold text-terracota transition hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Accede aquí</a></p>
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
