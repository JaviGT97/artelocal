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
<body class="bg-white font-texto text-tinta antialiased">
    <div id="app"></div>

    <header class="sticky top-0 z-40 border-b border-arena bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="#inicio" class="flex items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-label="ArteLocal, ir al inicio">
                <span class="flex h-10 w-10 items-center justify-center rounded-t-full rounded-b-xl bg-terracota font-titulares text-xl font-bold text-white" aria-hidden="true">A</span>
                <span class="font-titulares text-2xl font-bold tracking-tight">Arte<span class="text-terracota">Local</span></span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium md:flex" aria-label="Navegación principal">
                <a href="#inicio" class="rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Inicio</a>
                <a href="#categorias" class="rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Categorías</a>
                <a href="#artesanos" class="rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Para artesanos</a>
                <a href="#planes" class="rounded-md py-1 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Planes</a>
            </nav>
            <a href="#artesanos" class="rounded-full bg-terracota px-4 py-2 text-sm font-semibold text-white transition hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:px-5">Vender en ArteLocal</a>
        </div>
    </header>

    <main id="inicio">
        <section class="relative overflow-hidden bg-crema">
            <div class="patron-puntos absolute inset-y-0 right-0 hidden w-1/3 lg:block" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:py-24">
                <div>
                    <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-oliva shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-oliva" aria-hidden="true"></span>
                        Hecho aquí, cerca de ti
                    </p>
                    <h1 class="font-titulares text-4xl leading-tight font-bold tracking-tight text-balance sm:text-5xl lg:text-6xl">
                        Compra a los artesanos de tu tierra, <span class="text-terracota">sin intermediarios abusivos</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-tinta/75">
                        Cerámica, textil, madera y productos de pequeños talleres andaluces en una sola tienda. Tú compras piezas con historia y quien las hace cobra lo justo por su trabajo.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="#categorias" class="rounded-full bg-terracota px-7 py-3.5 font-semibold text-white shadow-sm transition hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver categorías</a>
                        <a href="#artesanos" class="rounded-full border-2 border-oliva bg-white px-7 py-3.5 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva">Vender en ArteLocal</a>
                    </div>
                </div>
                <div class="relative mx-auto w-full max-w-md" aria-hidden="true">
                    <div class="absolute -top-6 -right-2 h-28 w-28 rounded-full bg-oliva-suave"></div>
                    <div class="relative overflow-hidden rounded-t-[10rem] rounded-b-3xl bg-terracota px-8 pt-14 pb-10 text-white shadow-xl">
                        <div class="patron-puntos absolute inset-0 opacity-40"></div>
                        <div class="relative">
                            <p class="font-titulares text-3xl leading-snug font-semibold">Del taller<br>a tu casa</p>
                            <p class="mt-4 max-w-xs leading-relaxed text-white/85">Cada pieza sale de manos conocidas: pequeños talleres y comercios de proximidad que venden sin depender de los grandes marketplaces.</p>
                            <div class="mt-8 flex gap-2">
                                <span class="rounded-full bg-white/20 px-3 py-1 text-sm font-medium">Cerámica</span>
                                <span class="rounded-full bg-white/20 px-3 py-1 text-sm font-medium">Textil</span>
                                <span class="rounded-full bg-white/20 px-3 py-1 text-sm font-medium">Madera</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-5 -left-3 rounded-2xl bg-white px-5 py-4 shadow-lg sm:-left-8">
                        <p class="font-titulares text-lg font-bold text-oliva">Trato directo</p>
                        <p class="text-sm text-tinta/70">Sin capas de intermediarios</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-b border-arena bg-white" aria-label="Valores de ArteLocal">
            <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 sm:px-8 md:grid-cols-3">
                <div class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-terracota-suave text-terracota" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21c-4 0-7-3-7-7V6l7-3 7 3v8c0 4-3 7-7 7Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <h2 class="font-titulares text-xl font-semibold">Hecho a mano</h2>
                        <p class="mt-1 leading-relaxed text-tinta/70">Piezas únicas o en series cortas, con el tiempo y el cuidado que no cabe en una cadena de montaje.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-oliva-suave text-oliva" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.6"/></svg>
                    </span>
                    <div>
                        <h2 class="font-titulares text-xl font-semibold">Comercio de proximidad</h2>
                        <p class="mt-1 leading-relaxed text-tinta/70">El dinero se queda en tu entorno y ayuda a que los talleres y tiendas de siempre sigan abiertos.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-terracota-suave text-terracota" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.6A8.5 8.5 0 1 1 21 11.5Z"/></svg>
                    </span>
                    <div>
                        <h2 class="font-titulares text-xl font-semibold">Trato directo</h2>
                        <p class="mt-1 leading-relaxed text-tinta/70">Sabes quién hace lo que compras y puedes preguntarle por su proceso, sus materiales y sus plazos.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="categorias" class="scroll-mt-24 bg-white">
            <div class="mx-auto max-w-6xl px-5 py-16 sm:px-8 lg:py-20">
                <div class="max-w-2xl">
                    <p class="text-sm font-bold tracking-widest text-terracota uppercase">Categorías</p>
                    <h2 class="mt-3 font-titulares text-3xl font-bold tracking-tight sm:text-4xl">Oficios de siempre, tienda de hoy</h2>
                    <p class="mt-4 text-lg leading-relaxed text-tinta/70">Un escaparate pensado para talleres pequeños y comercio local, con espacio para cada oficio.</p>
                </div>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="group rounded-3xl border border-arena bg-crema p-7 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-terracota text-white" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6M10 3c0 3-3 4-3 8a5 5 0 0 0 10 0c0-4-3-5-3-8"/><path d="M7 21h10"/></svg>
                        </span>
                        <h3 class="mt-5 font-titulares text-2xl font-semibold">Cerámica</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Barro, torno y horno: vajillas, jarrones y piezas de autor con raíz andaluza.</p>
                    </article>
                    <article class="group rounded-3xl border border-arena bg-white p-7 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-oliva text-white" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6c3-2 5 2 8 0s5 2 8 0M4 12c3-2 5 2 8 0s5 2 8 0M4 18c3-2 5 2 8 0s5 2 8 0"/></svg>
                        </span>
                        <h3 class="mt-5 font-titulares text-2xl font-semibold">Textil</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Tejidos, bordados y prendas hechas despacio, lejos de la moda de usar y tirar.</p>
                    </article>
                    <article class="group rounded-3xl border border-arena bg-crema p-7 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-terracota text-white" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4"/></svg>
                        </span>
                        <h3 class="mt-5 font-titulares text-2xl font-semibold">Madera</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Muebles, utensilios y objetos de olivo y otras maderas trabajadas a mano.</p>
                    </article>
                    <article class="group rounded-3xl border border-arena bg-white p-7 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-oliva text-white" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19C5 10 11 4 20 4c0 9-6 15-15 15Z"/><path d="M5 19c3-6 7-10 12-12"/></svg>
                        </span>
                        <h3 class="mt-5 font-titulares text-2xl font-semibold">Cosmética natural</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Jabones, aceites y cuidados elaborados en pequeños lotes con ingredientes cercanos.</p>
                    </article>
                    <article class="group rounded-3xl border border-arena bg-crema p-7 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-terracota text-white" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3h8M9 3v4l-2 3v11h10V10l-2-3V3"/><path d="M7 14h10"/></svg>
                        </span>
                        <h3 class="mt-5 font-titulares text-2xl font-semibold">Alimentación artesana</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Aceite, conservas, dulces y productos de la despensa hechos como antes.</p>
                    </article>
                    <article class="group rounded-3xl border border-arena bg-white p-7 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="flex h-14 w-14 items-center justify-center rounded-t-full rounded-b-2xl bg-oliva text-white" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 5 6-5 12L7 9l5-6Z"/><path d="M7 9h10M12 3 9.5 9 12 21l2.5-12L12 3"/></svg>
                        </span>
                        <h3 class="mt-5 font-titulares text-2xl font-semibold">Joyería</h3>
                        <p class="mt-2 leading-relaxed text-tinta/70">Piezas de autor en plata y otros materiales, diseñadas y acabadas en el taller.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="artesanos" class="scroll-mt-24 bg-oliva text-white">
            <div class="mx-auto max-w-6xl px-5 py-16 sm:px-8 lg:py-20">
                <div class="grid items-end gap-6 lg:grid-cols-2">
                    <div>
                        <p class="text-sm font-bold tracking-widest text-oliva-suave uppercase">Para artesanos</p>
                        <h2 class="mt-3 font-titulares text-3xl font-bold tracking-tight sm:text-4xl">Tu taller, tu tienda, tus normas</h2>
                    </div>
                    <p class="text-lg leading-relaxed text-white/85">ArteLocal está pensado para que un taller pequeño o una tienda de barrio venda por internet sin programar y sin entregar su margen a un gigante.</p>
                </div>
                <ol class="mt-12 grid gap-5 md:grid-cols-3">
                    <li class="rounded-3xl bg-white/10 p-7">
                        <span class="font-titulares text-5xl font-bold text-oliva-suave" aria-hidden="true">1</span>
                        <h3 class="mt-4 font-titulares text-2xl font-semibold">Crea tu tienda</h3>
                        <p class="mt-2 leading-relaxed text-white/85">Regístrate, ponle nombre a tu espacio y cuenta quién eres y cómo trabajas. Sin tocar una línea de código.</p>
                    </li>
                    <li class="rounded-3xl bg-white/10 p-7">
                        <span class="font-titulares text-5xl font-bold text-oliva-suave" aria-hidden="true">2</span>
                        <h3 class="mt-4 font-titulares text-2xl font-semibold">Sube tus productos</h3>
                        <p class="mt-2 leading-relaxed text-white/85">Añade fotos, precios y existencias desde un panel sencillo, pensado para el día a día del taller.</p>
                    </li>
                    <li class="rounded-3xl bg-white/10 p-7">
                        <span class="font-titulares text-5xl font-bold text-oliva-suave" aria-hidden="true">3</span>
                        <h3 class="mt-4 font-titulares text-2xl font-semibold">Cobra con Stripe</h3>
                        <p class="mt-2 leading-relaxed text-white/85">Los pagos se procesan con Stripe, una pasarela externa segura: tu tienda nunca toca los datos de tarjeta.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section id="planes" class="scroll-mt-24 bg-crema">
            <div class="mx-auto max-w-6xl px-5 py-16 sm:px-8 lg:py-20">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold tracking-widest text-terracota uppercase">Planes</p>
                    <h2 class="mt-3 font-titulares text-3xl font-bold tracking-tight sm:text-4xl">Precios claros, sin letra pequeña</h2>
                    <p class="mt-4 text-lg leading-relaxed text-tinta/70">Empieza gratis y crece cuando tu tienda lo necesite. La comisión baja a medida que subes de plan.</p>
                </div>
                <div class="mt-12 grid items-stretch gap-5 lg:grid-cols-3">
                    <article class="flex flex-col rounded-3xl border border-arena bg-white p-8">
                        <h3 class="font-titulares text-2xl font-semibold">Semilla</h3>
                        <p class="mt-4"><span class="font-titulares text-5xl font-bold">0 €</span><span class="text-tinta/60"> /mes</span></p>
                        <p class="mt-3 leading-relaxed text-tinta/70">Para dar el primer paso y probar la venta en línea sin coste fijo.</p>
                        <ul class="mt-6 flex-1 space-y-3 text-tinta/80">
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Comisión del 5 % por venta</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Hasta 10 productos</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Subdominio de ArteLocal</li>
                        </ul>
                        <a href="#artesanos" class="mt-8 rounded-full border-2 border-terracota px-6 py-3 text-center font-semibold text-terracota transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Empezar gratis</a>
                    </article>
                    <article class="relative flex flex-col rounded-3xl border-2 border-terracota bg-white p-8 shadow-xl">
                        <span class="absolute -top-3.5 left-8 rounded-full bg-terracota px-3.5 py-1 text-sm font-bold text-white">El favorito del taller</span>
                        <h3 class="font-titulares text-2xl font-semibold">Taller</h3>
                        <p class="mt-4"><span class="font-titulares text-5xl font-bold">12 €</span><span class="text-tinta/60"> /mes</span></p>
                        <p class="mt-3 leading-relaxed text-tinta/70">Para talleres que ya venden y quieren crecer con su propia marca.</p>
                        <ul class="mt-6 flex-1 space-y-3 text-tinta/80">
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Comisión del 3 % por venta</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Hasta 100 productos</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Dominio propio e informes básicos</li>
                        </ul>
                        <a href="#artesanos" class="mt-8 rounded-full bg-terracota px-6 py-3 text-center font-semibold text-white transition hover:bg-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear mi tienda</a>
                    </article>
                    <article class="flex flex-col rounded-3xl border border-arena bg-white p-8">
                        <h3 class="font-titulares text-2xl font-semibold">Cooperativa</h3>
                        <p class="mt-4"><span class="font-titulares text-5xl font-bold">29 €</span><span class="text-tinta/60"> /mes</span></p>
                        <p class="mt-3 leading-relaxed text-tinta/70">Para equipos y colectivos que venden juntos bajo un mismo techo.</p>
                        <ul class="mt-6 flex-1 space-y-3 text-tinta/80">
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Comisión del 1,5 % por venta</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Productos ilimitados y 3 usuarios</li>
                            <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Facturas PDF automáticas</li>
                        </ul>
                        <a href="#artesanos" class="mt-8 rounded-full border-2 border-terracota px-6 py-3 text-center font-semibold text-terracota transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Hablar con ArteLocal</a>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-tinta text-white">
        <div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-3">
            <div>
                <p class="font-titulares text-2xl font-bold">Arte<span class="text-terracota-suave">Local</span></p>
                <p class="mt-3 max-w-xs leading-relaxed text-white/70">Tienda en línea para artesanos y comercio de proximidad, nacida en Andalucía.</p>
            </div>
            <nav aria-label="Secciones de ArteLocal">
                <p class="font-semibold">Explora</p>
                <ul class="mt-4 space-y-2.5 text-white/75">
                    <li><a href="#categorias" class="rounded-md transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Categorías</a></li>
                    <li><a href="#artesanos" class="rounded-md transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Para artesanos</a></li>
                    <li><a href="#planes" class="rounded-md transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Planes</a></li>
                </ul>
            </nav>
            <nav aria-label="Información legal">
                <p class="font-semibold">Legal</p>
                <ul class="mt-4 space-y-2.5 text-white/75">
                    <li><a href="#" class="rounded-md transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Aviso legal</a></li>
                    <li><a href="#" class="rounded-md transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Privacidad</a></li>
                    <li><a href="#" class="rounded-md transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota-suave">Términos</a></li>
                </ul>
            </nav>
        </div>
        <div class="border-t border-white/15">
            <p class="mx-auto max-w-6xl px-5 py-5 text-sm text-white/60 sm:px-8">ArteLocal es un proyecto intermodular del Grado Superior de Desarrollo de Aplicaciones Web, en construcción paso a paso.</p>
        </div>
    </footer>
</body>
</html>
