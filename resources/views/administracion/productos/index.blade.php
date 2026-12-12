@extends('administracion.plantilla')

@section('titulo', 'Productos')

@section('contenido')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
                <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
                Administración
            </p>
            <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Productos</h1>
            <p class="mt-3 text-lg text-tinta/70">{{ $productos->count() }} {{ $productos->count() === 1 ? 'producto' : 'productos' }} con los filtros actuales.</p>
        </div>
        <a href="{{ route('administracion.productos.crear') }}" class="inline-flex min-h-11 items-center boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Crear producto</a>
    </div>

    <form method="GET" action="{{ route('administracion.productos.index') }}" class="mt-8 grid gap-3 rounded-3xl border border-arena bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-4" role="search">
        <div>
            <label for="buscar" class="font-semibold">Buscar por nombre</label>
            <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" placeholder="Por ejemplo, cuenco" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
        </div>
        <div>
            <label for="categoria" class="font-semibold">Categoría</label>
            <select id="categoria" name="categoria" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                <option value="">Todas</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected((string) $categoriaId === (string) $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="estado" class="font-semibold">Estado</label>
            <select id="estado" name="estado" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                <option value="todos" @selected($estado === 'todos')>Todos</option>
                <option value="activos" @selected($estado === 'activos')>Activos</option>
                <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="inline-flex min-h-12 flex-1 items-center justify-center boton-principal rounded-full px-5 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Filtrar</button>
            <a href="{{ route('administracion.productos.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-5 py-2.5 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Limpiar</a>
        </div>
    </form>

    @if ($productos->isEmpty())
        <p class="mt-8 rounded-3xl border border-arena bg-white p-8 text-center text-lg text-tinta/70 shadow-sm">Ningún producto coincide con esos filtros. <a href="{{ route('administracion.productos.index') }}" class="font-semibold text-terracota underline underline-offset-4">Ver todos</a></p>
    @else
        <div class="mt-8 hidden overflow-hidden rounded-3xl border border-arena bg-white shadow-sm md:block">
            <table class="w-full text-left">
                <caption class="sr-only">Listado de productos de la tienda</caption>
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
                            <td class="px-5 py-4 font-medium">{{ $producto->precioFormateado }}</td>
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
                                    <a href="{{ route('administracion.productos.editar', $producto) }}" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Editar</a>
                                    <form method="POST" action="{{ route('administracion.productos.alternar', $producto) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">{{ $producto->activo ? 'Desactivar' : 'Activar' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('administracion.productos.eliminar', $producto) }}" onsubmit="return confirm('¿Eliminar este producto? Esta acción no se puede deshacer.')">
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
            @foreach ($productos as $producto)
                <article class="rounded-3xl border border-arena bg-white p-5 shadow-sm">
                    <div class="flex items-start gap-3">
                        @if ($producto->imagen)
                            <img src="{{ asset($producto->imagen) }}" alt="" loading="lazy" class="h-16 w-16 shrink-0 rounded-2xl object-cover ring-1 ring-arena">
                        @endif
                        <div>
                            <h2 class="font-titulares text-xl font-semibold">{{ $producto->nombre }}</h2>
                            <p class="text-sm text-tinta/60">{{ $producto->categoria->nombre }} · {{ $producto->precioFormateado }} · {{ $producto->existencias }} en stock</p>
                            <p class="mt-2">
                                @if ($producto->activo)
                                    <span class="rounded-full bg-oliva-suave px-3 py-1 text-sm font-bold text-oliva-oscuro">Activo</span>
                                @else
                                    <span class="rounded-full bg-tinta/10 px-3 py-1 text-sm font-bold text-tinta/60">Inactivo</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-1 border-t border-arena/70 pt-3">
                        <a href="{{ route('administracion.productos.editar', $producto) }}" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Editar</a>
                        <form method="POST" action="{{ route('administracion.productos.alternar', $producto) }}">
                            @csrf
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-3 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">{{ $producto->activo ? 'Desactivar' : 'Activar' }}</button>
                        </form>
                        <form method="POST" action="{{ route('administracion.productos.eliminar', $producto) }}" onsubmit="return confirm('¿Eliminar este producto? Esta acción no se puede deshacer.')">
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
