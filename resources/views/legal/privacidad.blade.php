<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Política de privacidad de ArteLocal: qué datos se recogen, para qué, durante cuánto tiempo y qué derechos tienes.">
    <title>Privacidad — ArteLocal</title>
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
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Privacidad</h1>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-tinta/70">Qué datos tuyos guarda ArteLocal, para qué los usa y cómo puedes ejercer tus derechos. En español claro.</p>
            <p class="mt-5 inline-flex flex-wrap items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-tinta/70 ring-1 ring-arena">
                Última actualización: 12 de diciembre de 2026
                <span class="rounded-full bg-terracota-suave px-2.5 py-0.5 text-xs font-bold text-terracota-oscuro">Proyecto en construcción</span>
            </p>

            <div class="mt-10 grid items-start gap-8 lg:grid-cols-[19rem_1fr] lg:gap-12">
                <nav class="tarjeta-moderna rounded-3xl border border-arena bg-white p-4 shadow-sm lg:sticky lg:top-28" aria-label="Índice de esta página">
                    <p class="px-3 pt-2 text-sm font-bold tracking-widest text-terracota uppercase">En esta página</p>
                    <ul class="mt-3 space-y-1">
                            <li><a href="#responsable" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Responsable del tratamiento</a></li>
                            <li><a href="#datos" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Datos que se recogen hoy</a></li>
                            <li><a href="#finalidades" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Para qué se usan</a></li>
                            <li><a href="#base-juridica" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Base jurídica</a></li>
                            <li><a href="#conservacion" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Cuánto tiempo se guardan</a></li>
                            <li><a href="#encargados" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Quién más puede tratar tus datos</a></li>
                            <li><a href="#derechos" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Tus derechos</a></li>
                            <li><a href="#seguridad" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Seguridad</a></li>
                            <li><a href="#menores" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Menores de edad</a></li>
                    </ul>
                </nav>

                <article class="tarjeta-moderna space-y-10 rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-8 lg:p-10">
                    <section id="responsable" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Responsable del tratamiento</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">El responsable es <strong>Javier Garrido Terrón</strong>, titular del proyecto ArteLocal, en construcción como proyecto intermodular. Contacto para cualquier asunto de privacidad: <a href="mailto:garridoterronjavier@gmail.com" class="font-semibold text-terracota-oscuro underline decoration-terracota/40 underline-offset-4 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">garridoterronjavier@gmail.com</a>.</p>                        <p class="mt-4 leading-relaxed text-tinta/75">Datos identificativos completos del responsable: <span class="rounded-md bg-terracota-suave px-2 py-0.5 font-semibold text-terracota-oscuro">pendiente de completar antes de la puesta en producción</span>.</p>
                    </section>

                    <section id="datos" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Datos que se recogen hoy</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Solo se recogen los datos imprescindibles para que la cuenta y la tienda de demostración funcionen:</p>                        <ul class="mt-4 space-y-2.5 leading-relaxed text-tinta/75">
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span><strong>Cuenta:</strong> nombre, correo electrónico y contraseña. La contraseña nunca se guarda en claro: se almacena cifrada con hash.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span><strong>Sesión:</strong> los datos técnicos necesarios para mantener tu sesión iniciada y protegerla.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span><strong>Carrito:</strong> los productos y cantidades que añades, guardados en tu sesión.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span><strong>Direcciones de entrega:</strong> nombre de quien recibe, calle, número, piso, código postal, localidad, provincia y teléfono que guardes en tu cuenta.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span><strong>Elección de cookies:</strong> si aceptaste o rechazaste el aviso de cookies, para no volver a preguntártelo.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span><strong>Ubicación opcional:</strong> solo si pulsas «Usar mi ubicación» y concedes el permiso del navegador. ArteLocal no la almacena.</span></li>
                        </ul>                        <p class="mt-4 leading-relaxed text-tinta/75">No se recogen datos de tarjeta en ningún caso. Cuando el pago se active, lo procesará Stripe en su propia pasarela y ArteLocal no tocará esos datos. Tampoco hay analítica activa: Google Analytics solo se activaría en el futuro con tu consentimiento previo. Google Maps tampoco se carga al abrir una dirección: solo aparece si pulsas «Mostrar mapa».</p>
                    </section>

                    <section id="finalidades" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Para qué se usan</h2>
                        <ul class="mt-4 space-y-2.5 leading-relaxed text-tinta/75">
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Crear y mantener tu cuenta y permitirte iniciar sesión.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Guardar tu carrito durante la navegación.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Guardar tus direcciones de entrega y, solo si lo pides, ayudarte a comprobarlas en un mapa o rellenarlas desde tu ubicación.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Proteger la página frente a abusos, por ejemplo limitando los intentos de acceso.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Responder a los correos que nos escribas.</span></li>
                        </ul>
                    </section>

                    <section id="base-juridica" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Base jurídica</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">El tratamiento se apoya en la ejecución de la relación contigo como persona usuaria registrada, en tu consentimiento cuando lo des expresamente y en el interés legítimo de mantener la seguridad de la plataforma, conforme al Reglamento General de Protección de Datos (RGPD) y a la Ley Orgánica 3/2018, de protección de datos personales (LOPDGDD).</p>
                    </section>

                    <section id="conservacion" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Cuánto tiempo se guardan</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Los datos de la cuenta y las direcciones guardadas se conservan mientras mantengas la cuenta activa o hasta que elimines cada dirección. Los datos de sesión y carrito desaparecen al cerrar sesión o caducar la sesión. La ubicación opcional no se almacena en ArteLocal. Si pides la supresión de tu cuenta, tus datos se eliminarán salvo que una obligación legal exija conservar alguno.</p>
                    </section>

                    <section id="encargados" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Quién más puede tratar tus datos</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">El proyecto y su alojamiento técnico tratan los datos de tu cuenta y tus direcciones. Solo si pulsas «Mostrar mapa», <strong>Google Maps</strong> recibirá desde tu navegador la dirección o las coordenadas que quieras ver y podrá instalar cookies de terceros. Solo si pulsas «Usar mi ubicación» y concedes el permiso, tu navegador enviará las coordenadas a <strong>OpenStreetMap</strong> para tratar de convertirlas en una dirección postal; ArteLocal no almacena esa ubicación. Está previsto que, cuando se active el pago, <strong>Stripe</strong> trate los datos necesarios para cobrar como encargado del tratamiento, y que el proveedor de alojamiento de producción aloje la aplicación y su base de datos. No se venden datos personales ni se ceden para publicidad.</p>
                    </section>

                    <section id="derechos" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Tus derechos</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Puedes ejercer en cualquier momento tus derechos de acceso, rectificación, supresión, oposición, portabilidad y limitación del tratamiento escribiendo a <a href="mailto:garridoterronjavier@gmail.com" class="font-semibold text-terracota-oscuro underline decoration-terracota/40 underline-offset-4 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">garridoterronjavier@gmail.com</a>. Se te responderá en el plazo que marca el RGPD. Si consideras que tus datos no se han tratado correctamente, puedes reclamar ante la Agencia Española de Protección de Datos (AEPD).</p>
                    </section>

                    <section id="seguridad" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Seguridad</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Las contraseñas se guardan con hash, los formularios llevan protección CSRF, la sesión se regenera al iniciar sesión y el acceso tiene límite de intentos contra fuerza bruta. Aun así, ArteLocal sigue en construcción y no debe usarse todavía para compras reales.</p>
                    </section>

                    <section id="menores" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Menores de edad</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">ArteLocal no está dirigido a menores de 14 años. Si se detecta una cuenta de una persona menor de esa edad sin consentimiento de quien ostente su patria potestad, se eliminará.</p>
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
