<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Términos y condiciones de ArteLocal: cuentas, compra prevista, precios, pago, envío, desistimiento y planes para artesanos.">
    <title>Términos y condiciones — ArteLocal</title>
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
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Términos y condiciones</h1>
            <p class="mt-4 max-w-2xl text-lg leading-relaxed text-tinta/70">Las reglas de uso de ArteLocal y cómo funcionará la compra cuando la tienda esté operativa. Lo que aún no funciona, se dice claramente.</p>
            <p class="mt-5 inline-flex flex-wrap items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-tinta/70 ring-1 ring-arena">
                Última actualización: 12 de diciembre de 2026
                <span class="rounded-full bg-terracota-suave px-2.5 py-0.5 text-xs font-bold text-terracota-oscuro">Proyecto en construcción</span>
            </p>

            <div class="mt-10 grid items-start gap-8 lg:grid-cols-[19rem_1fr] lg:gap-12">
                <nav class="tarjeta-moderna rounded-3xl border border-arena bg-white p-4 shadow-sm lg:sticky lg:top-28" aria-label="Índice de esta página">
                    <p class="px-3 pt-2 text-sm font-bold tracking-widest text-terracota uppercase">En esta página</p>
                    <ul class="mt-3 space-y-1">
                            <li><a href="#objeto" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Objeto y estado del proyecto</a></li>
                            <li><a href="#cuentas" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Cuentas y roles</a></li>
                            <li><a href="#compra" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Proceso de compra previsto</a></li>
                            <li><a href="#precios" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Precios e impuestos</a></li>
                            <li><a href="#pago" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Pago</a></li>
                            <li><a href="#envio" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Envío</a></li>
                            <li><a href="#desistimiento" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Desistimiento y devoluciones</a></li>
                            <li><a href="#artesanos" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Responsabilidad de artesanos y plataforma</a></li>
                            <li><a href="#planes" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Planes para artesanos</a></li>
                            <li><a href="#modificaciones" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Modificación de las condiciones</a></li>
                            <li><a href="#legislacion" class="flex min-h-11 items-center rounded-xl px-3 py-2 font-medium text-tinta/75 transition hover:bg-crema hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Legislación aplicable</a></li>
                    </ul>
                </nav>

                <article class="tarjeta-moderna space-y-10 rounded-3xl border border-arena bg-white p-5 shadow-sm sm:p-8 lg:p-10">
                    <section id="objeto" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Objeto y estado del proyecto</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">ArteLocal es una plataforma en construcción para que artesanos y pequeños comercios vendan directamente. En esta fase es un proyecto intermodular en demostración: el catálogo es de ejemplo, no hay ventas reales y el pago todavía no está operativo. Las condiciones de compra descritas aquí son el modelo previsto para la puesta en producción.</p>
                    </section>

                    <section id="cuentas" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Cuentas y roles</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Para comprar o vender hará falta una cuenta con nombre, correo y contraseña. Existen tres tipos de cuenta: <strong>cliente</strong>, que compra; <strong>artesano</strong>, que vende desde su tienda; y <strong>administrador</strong>, que gestiona la plataforma. Eres responsable de cuidar tu contraseña y de la actividad de tu cuenta.</p>
                    </section>

                    <section id="compra" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Proceso de compra previsto</h2>
                        <ul class="mt-4 space-y-2.5 leading-relaxed text-tinta/75">
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Eliges los productos y los añades al carrito.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Revisas el resumen con precios y envío antes de pagar.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Pagas en la pasarela externa de Stripe, sin que ArteLocal toque los datos de tu tarjeta.</span></li>
                            <li class="flex gap-3"><span class="mt-1 font-bold text-terracota" aria-hidden="true">✓</span><span>Recibes la confirmación del pedido y el artesano prepara el envío desde su taller.</span></li>
                        </ul>                        <p class="mt-4 leading-relaxed text-tinta/75">Hasta que el pago se active, el botón de finalizar compra permanece en espera y ningún pedido se considera realizado.</p>
                    </section>

                    <section id="precios" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Precios e impuestos</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Los precios se muestran en euros con el IVA incluido. El coste de envío, cuando exista, se mostrará antes de confirmar el pedido, sin cargos sorpresa al final.</p>
                    </section>

                    <section id="pago" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Pago</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">El cobro previsto se realizará con Stripe, proveedor externo de pagos que cumple la normativa europea de pagos y la seguridad PCI DSS. ArteLocal nunca almacena ni procesa números de tarjeta.</p>
                    </section>

                    <section id="envio" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Envío</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Cada artesano enviará sus piezas desde su taller, por lo que los plazos y costes podrán variar según la tienda y el destino. Esas condiciones se mostrarán en cada producto y en el resumen del pedido antes de pagar.</p>
                    </section>

                    <section id="desistimiento" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Desistimiento y devoluciones</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">En compras a distancia, la persona consumidora tiene derecho a desistir en un plazo de <strong>14 días naturales</strong> desde que recibe el producto, sin necesidad de justificarlo, conforme a la normativa española de defensa de consumidores. Existen excepciones legales, como los productos personalizados o confeccionados a medida, los bienes perecederos y los precintados que no puedan devolverse por higiene una vez abiertos. El procedimiento concreto de devolución se detallará en cada tienda antes de la puesta en producción.</p>
                    </section>

                    <section id="artesanos" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Responsabilidad de artesanos y plataforma</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Cada artesano responde de sus productos, descripciones, fotografías, stock, envío y garantía legal. ArteLocal aporta la plataforma, el cobro y el soporte de la tienda, y velará por retirar contenidos o tiendas que incumplan estas condiciones o la ley.</p>
                    </section>

                    <section id="planes" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Planes para artesanos</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">El modelo previsto es freemium con comisión por venta: plan <strong>Semilla</strong> gratuito con comisión del 5 %; plan <strong>Taller</strong> de 12 € al mes con comisión del 3 %; y plan <strong>Cooperativa</strong> de 29 € al mes con comisión del 1,5 %. Son condiciones de planificación del proyecto, todavía no contratables, y se confirmarán antes de abrir el registro de tiendas.</p>
                    </section>

                    <section id="modificaciones" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Modificación de las condiciones</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Estas condiciones pueden actualizarse a medida que el proyecto avance. La fecha de última actualización figura al principio de la página, y los cambios importantes se comunicarán a las personas registradas antes de que les afecten.</p>
                    </section>

                    <section id="legislacion" class="scroll-mt-28">
                        <h2 class="font-titulares text-2xl font-semibold tracking-tight sm:text-3xl">Legislación aplicable</h2>
                        <p class="mt-4 leading-relaxed text-tinta/75">Estas condiciones se rigen por la legislación española, incluida la normativa de consumidores y usuarios, la LSSI-CE y el RGPD. Nada de lo aquí escrito limita los derechos que la ley reconoce a las personas consumidoras.</p>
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
