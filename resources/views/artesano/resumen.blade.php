@extends('artesano.plantilla')

@section('titulo', 'Resumen de mi tienda')

@section('contenido')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                Mi tienda
            </p>
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">{{ $tienda->nombre }}</h1>
            <p class="mt-3 max-w-2xl text-lg text-tinta/70">
                Plan {{ $tienda->plan_formateado }}@if ($tienda->localidad) · {{ $tienda->localidad }}@endif
                @if (! $tienda->activa)
                    · <span class="font-semibold text-terracota-oscuro">Tienda desactivada: tu página pública no se ve.</span>
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('tienda.mostrar', $tienda->slug) }}" class="inline-flex min-h-11 items-center rounded-full border border-arena bg-white px-6 py-3 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Ver página pública</a>
            <a href="{{ route('mi-tienda.productos.crear') }}" class="inline-flex min-h-11 items-center boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Añadir producto</a>
        </div>
    </div>

    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-total">
            <h2 id="titulo-total" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Productos</h2>
            <p class="mt-3 font-titulares text-5xl font-bold">{{ $totalProductos }}</p>
            <p class="mt-2 text-tinta/65">
                @if ($limiteProductos === null)
                    Sin límite en el plan {{ $tienda->plan_formateado }}.
                @else
                    de {{ $limiteProductos }} permitidos en el plan {{ $tienda->plan_formateado }}.
                @endif
            </p>
            @if ($limiteProductos !== null)
                <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-crema ring-1 ring-arena" role="progressbar" aria-valuenow="{{ $totalProductos }}" aria-valuemin="0" aria-valuemax="{{ $limiteProductos }}" aria-label="Productos usados del plan">
                    <div class="h-full rounded-full bg-gradient-to-r from-terracota-claro to-terracota" style="width: {{ min(100, $limiteProductos > 0 ? round($totalProductos * 100 / $limiteProductos) : 0) }}%"></div>
                </div>
                @if ($totalProductos >= $limiteProductos)
                    <p class="mt-3 font-medium text-terracota-oscuro">Has alcanzado el límite de tu plan. <a href="{{ route('mi-tienda.plan.index') }}" class="font-semibold underline underline-offset-4">Revisa los planes</a> si tu taller necesita más espacio.</p>
                @endif
            @endif
        </section>
        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-activos">
            <h2 id="titulo-activos" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Activos</h2>
            <p class="mt-3 font-titulares text-5xl font-bold">{{ $productosActivos }}</p>
            <p class="mt-2 text-tinta/65">Visibles en tu página y en el catálogo.</p>
        </section>
        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-agotados">
            <h2 id="titulo-agotados" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Agotados</h2>
            <p class="mt-3 font-titulares text-5xl font-bold">{{ $productosAgotados }}</p>
            <p class="mt-2 text-tinta/65">Sin existencias ahora mismo en el taller.</p>
        </section>
        <section class="tarjeta-moderna rounded-3xl border border-arena bg-white p-6 shadow-sm" aria-labelledby="titulo-datos">
            <h2 id="titulo-datos" class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Tu escaparate</h2>
            <p class="mt-3 leading-relaxed text-tinta/70">Cuida el nombre, la descripción y la localidad que ven tus clientes.</p>
            <a href="{{ route('mi-tienda.tienda.editar') }}" class="mt-4 inline-flex min-h-11 items-center font-semibold text-terracota underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Editar datos de la tienda</a>
        </section>
    </div>
@endsection
