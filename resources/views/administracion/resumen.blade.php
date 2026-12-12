@extends('administracion.plantilla')

@section('titulo', 'Resumen de administración')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight text-balance sm:text-5xl">Resumen de la tienda</h1>
    <p class="mt-4 max-w-2xl text-lg leading-relaxed text-tinta/70">Cifras reales de la base de datos, sin adornos. Desde aquí gestionas productos, categorías y usuarios.</p>

    <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-productos">
            <h2 id="titulo-productos" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Productos</h2>
            <p class="mt-3 font-titulares text-4xl font-bold">{{ $productosActivos }} <span class="text-lg font-semibold text-tinta/55">activos</span></p>
            <p class="mt-1 text-tinta/65">{{ $productosInactivos }} inactivos, ocultos en el catálogo.</p>
            <a href="{{ route('administracion.productos.index') }}" class="mt-5 inline-flex min-h-11 items-center boton-principal rounded-full px-5 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Gestionar productos</a>
        </section>

        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-categorias">
            <h2 id="titulo-categorias" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Categorías</h2>
            <p class="mt-3 font-titulares text-4xl font-bold">{{ $totalCategorias }}</p>
            <p class="mt-1 text-tinta/65">Familias de producto en la tienda.</p>
            <a href="{{ route('administracion.categorias.index') }}" class="mt-5 inline-flex min-h-11 items-center boton-principal rounded-full px-5 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Gestionar categorías</a>
        </section>

        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-usuarios">
            <h2 id="titulo-usuarios" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Usuarios por rol</h2>
            <ul class="mt-3 space-y-1.5 text-tinta/75">
                <li><strong class="font-titulares text-2xl text-tinta">{{ $usuariosPorRol['cliente'] }}</strong> clientes</li>
                <li><strong class="font-titulares text-2xl text-tinta">{{ $usuariosPorRol['artesano'] }}</strong> artesanos</li>
                <li><strong class="font-titulares text-2xl text-tinta">{{ $usuariosPorRol['administrador'] }}</strong> administradores</li>
            </ul>
            <a href="{{ route('administracion.usuarios.index') }}" class="mt-5 inline-flex min-h-11 items-center boton-principal rounded-full px-5 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Gestionar usuarios</a>
        </section>

        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-existencias">
            <h2 id="titulo-existencias" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Existencias</h2>
            <p class="mt-3 font-titulares text-4xl font-bold">{{ $productosAgotados }} <span class="text-lg font-semibold text-tinta/55">agotados</span></p>
            <p class="mt-1 text-tinta/65">{{ $productosStockBajo }} con stock bajo, de 1 a 5 unidades.</p>
            <a href="{{ route('administracion.productos.crear') }}" class="mt-5 inline-flex min-h-11 items-center rounded-full border border-arena bg-white px-5 py-2.5 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear producto</a>
        </section>
    </div>

    <section class="tarjeta-moderna mt-6 rounded-3xl border border-arena bg-white p-6 shadow-sm sm:p-7" aria-labelledby="titulo-revisar">
        <h2 id="titulo-revisar" class="font-titulares text-2xl font-semibold">Productos a revisar</h2>
        @if ($productosARevisar->isEmpty())
            <p class="mt-3 text-tinta/70">Ningún producto está agotado ni con stock bajo. Buen trabajo.</p>
        @else
            <ul class="mt-4 divide-y divide-arena/70">
                @foreach ($productosARevisar as $producto)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div>
                            <p class="font-semibold">{{ $producto->nombre }}</p>
                            <p class="text-sm text-tinta/60">{{ $producto->categoria->nombre }} · {{ $producto->precioFormateado }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            @if ($producto->existencias === 0)
                                <span class="rounded-full bg-terracota-suave px-3 py-1 text-sm font-bold text-terracota-oscuro">Agotado</span>
                            @else
                                <span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">Quedan {{ $producto->existencias }}</span>
                            @endif
                            <a href="{{ route('administracion.productos.editar', $producto) }}" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Editar</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
        <p class="mt-5 border-t border-arena/70 pt-4 text-tinta/65">Los pedidos aparecerán aquí cuando el pago en línea esté activo; de momento no hay ventas que mostrar.</p>
    </section>
@endsection
