@extends('administracion.plantilla')

@section('titulo', 'Categorías')

@section('contenido')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                Administración
            </p>
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Categorías</h1>
            <p class="mt-3 text-lg text-tinta/70">Una categoría con productos no se puede eliminar, para no perder piezas por accidente.</p>
        </div>
        <a href="{{ route('administracion.categorias.crear') }}" class="inline-flex min-h-11 items-center boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear categoría</a>
    </div>

    @if ($categorias->isEmpty())
        <p class="mt-8 rounded-3xl border border-arena bg-white p-8 text-center text-lg text-tinta/70 shadow-sm">Todavía no hay categorías. Crea la primera para poder añadir productos.</p>
    @else
        <div class="mt-8 hidden overflow-hidden rounded-3xl border border-arena bg-white shadow-sm md:block">
            <table class="w-full text-left">
                <caption class="sr-only">Listado de categorías de la tienda</caption>
                <thead>
                    <tr class="border-b border-arena bg-crema/70 text-sm tracking-wide text-tinta/60 uppercase">
                        <th scope="col" class="px-5 py-4 font-bold">Categoría</th>
                        <th scope="col" class="px-5 py-4 font-bold">Dirección en la tienda</th>
                        <th scope="col" class="px-5 py-4 font-bold">Productos</th>
                        <th scope="col" class="px-5 py-4 font-bold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-arena/70">
                    @foreach ($categorias as $categoria)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $categoria->nombre }}</p>
                                @if ($categoria->descripcion)
                                    <p class="mt-1 max-w-xl text-sm text-tinta/60">{{ $categoria->descripcion }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-tinta/70">/catalogo?categoria={{ $categoria->slug }}</td>
                            <td class="px-5 py-4 font-medium">{{ $categoria->productos_count }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-1">
                                    <a href="{{ route('administracion.categorias.editar', $categoria) }}" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Editar</a>
                                    <form method="POST" action="{{ route('administracion.categorias.eliminar', $categoria) }}" onsubmit="return confirm('¿Eliminar esta categoría? Esta acción no se puede deshacer.')">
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

        <div class="mt-8 grid gap-4 md:hidden">
            @foreach ($categorias as $categoria)
                <article class="rounded-3xl border border-arena bg-white p-5 shadow-sm">
                    <h2 class="font-titulares text-xl font-semibold">{{ $categoria->nombre }}</h2>
                    <p class="mt-1 text-sm text-tinta/60">{{ $categoria->productos_count }} {{ $categoria->productos_count === 1 ? 'producto' : 'productos' }} · /catalogo?categoria={{ $categoria->slug }}</p>
                    @if ($categoria->descripcion)
                        <p class="mt-2 text-tinta/70">{{ $categoria->descripcion }}</p>
                    @endif
                    <div class="mt-4 flex flex-wrap gap-1 border-t border-arena/70 pt-3">
                        <a href="{{ route('administracion.categorias.editar', $categoria) }}" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Editar</a>
                        <form method="POST" action="{{ route('administracion.categorias.eliminar', $categoria) }}" onsubmit="return confirm('¿Eliminar esta categoría? Esta acción no se puede deshacer.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota-oscuro transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Eliminar</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
