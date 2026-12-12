@extends('artesano.plantilla')

@section('titulo', 'Mis productos')

@section('contenido')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                Mi tienda
            </p>
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Mis productos</h1>
            <p class="mt-3 text-lg text-tinta/70">
                {{ $productos->count() }} {{ $productos->count() === 1 ? 'producto' : 'productos' }}
                @if ($limiteProductos !== null)
                    de {{ $limiteProductos }} del plan {{ $tienda->plan_formateado }}.
                @else
                    sin límite en el plan {{ $tienda->plan_formateado }}.
                @endif
            </p>
        </div>
        @if ($puedeAnadir)
            <a href="{{ route('mi-tienda.productos.crear') }}" class="inline-flex min-h-11 items-center boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Añadir producto</a>
        @endif
    </div>

    @if (! $puedeAnadir)
        <p class="mt-8 max-w-3xl rounded-3xl border border-arena bg-white p-6 text-lg text-tinta/75 shadow-sm" role="status">
            Has alcanzado el límite de {{ $limiteProductos }} productos del plan {{ $tienda->plan_formateado }}.
            <a href="{{ route('mi-tienda.plan.index') }}" class="font-semibold text-terracota underline underline-offset-4">Revisa los planes de ArteLocal</a>
            si tu taller necesita más espacio.
        </p>
    @endif

    @if ($productos->isEmpty())
        <p class="mt-8 rounded-3xl border border-arena bg-white p-8 text-center text-lg text-tinta/70 shadow-sm">Tu tienda todavía no tiene productos. Añade el primero y empezará a verse en tu página pública.</p>
    @else
        <div class="mt-8 overflow-x-auto rounded-3xl border border-arena bg-white shadow-sm">
            <table class="w-full min-w-[44rem] text-left">
                <caption class="sr-only">Listado de productos de tu tienda</caption>
                <thead>
                    <tr class="border-b border-arena bg-crema/70 text-sm tracking-wide text-tinta/60 uppercase">
                        <th scope="col" class="px-5 py-4 font-bold">Producto</th>
                        <th scope="col" class="px-5 py-4 font-bold">Categoría</th>
                        <th scope="col" class="px-5 py-4 font-bold">Precio</th>
                        <th scope="col" class="px-5 py-4 font-bold">Existencias</th>
                        <th scope="col" class="px-5 py-4 font-bold">Estado</th>
                        <th scope="col" class="px-5 py-4 font-bold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-arena/70">
                    @foreach ($productos as $producto)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($producto->imagen)
                                        <img src="{{ asset($producto->imagen) }}" alt="" loading="lazy" class="h-14 w-14 shrink-0 rounded-2xl object-cover ring-1 ring-arena">
                                    @else
                                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-crema font-titulares text-xl font-bold text-terracota ring-1 ring-arena" aria-hidden="true">A</span>
                                    @endif
                                    <span class="font-semibold">{{ $producto->nombre }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-tinta/75">{{ $producto->categoria->nombre }}</td>
                            <td class="px-5 py-4 font-medium">{{ $producto->precio_formateado }}</td>
                            <td class="px-5 py-4">
                                @if ($producto->existencias === 0)
                                    <span class="rounded-full bg-terracota-suave px-3 py-1 text-sm font-bold text-terracota-oscuro">Agotado</span>
                                @elseif ($producto->existencias <= 5)
                                    <span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ $producto->existencias }} · bajo</span>
                                @else
                                    {{ $producto->existencias }}
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if ($producto->activo)
                                    <span class="rounded-full bg-oliva-suave px-3 py-1 text-sm font-bold text-oliva-oscuro">Activo</span>
                                @else
                                    <span class="rounded-full bg-tinta/10 px-3 py-1 text-sm font-bold text-tinta/60">Inactivo</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-1">
                                    <a href="{{ route('mi-tienda.productos.editar', $producto) }}" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Editar</a>
                                    <form method="POST" action="{{ route('mi-tienda.productos.alternar', $producto) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">{{ $producto->activo ? 'Desactivar' : 'Activar' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('mi-tienda.productos.eliminar', $producto) }}" onsubmit="return confirm('¿Eliminar este producto? Esta acción no se puede deshacer.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota-oscuro transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
