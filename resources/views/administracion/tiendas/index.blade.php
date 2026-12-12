@extends('administracion.plantilla')

@section('titulo', 'Tiendas')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Tiendas</h1>
    <p class="mt-3 max-w-2xl text-lg text-tinta/70">Crea, edita, activa, desactiva y elimina tiendas para solucionar errores y hacer modificaciones rápidas sin tocar la base de datos.</p>

    <div class="mt-8">
        <a href="{{ route('administracion.tiendas.crear') }}" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-7 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Nueva tienda</a>
    </div>

    <form method="GET" action="{{ route('administracion.tiendas.index') }}" class="mt-8 flex max-w-5xl flex-wrap items-end gap-3 rounded-3xl border border-arena bg-white p-5 shadow-sm" role="search">
        <div class="min-w-56 flex-1">
            <label for="buscar" class="font-semibold">Buscar por nombre o localidad</label>
            <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" placeholder="Por ejemplo, Alfarería o Sevilla" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
        </div>
        <div>
            <label for="plan" class="font-semibold">Plan</label>
            <select id="plan" name="plan" class="mt-1.5 min-h-12 rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                <option value="todos" @selected($plan === 'todos')>Todos</option>
                @foreach ($planes as $clavePlan => $datosPlan)
                    <option value="{{ $clavePlan }}" @selected($plan === $clavePlan)>{{ $datosPlan['nombre'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="estado" class="font-semibold">Estado</label>
            <select id="estado" name="estado" class="mt-1.5 min-h-12 rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                <option value="todos" @selected($estado === 'todos')>Todas</option>
                <option value="activas" @selected($estado === 'activas')>Activas</option>
                <option value="inactivas" @selected($estado === 'inactivas')>Inactivas</option>
            </select>
        </div>
        <button type="submit" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-6 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Buscar</button>
        @if ($buscar !== '' || $plan !== 'todos' || $estado !== 'todos')
            <a href="{{ route('administracion.tiendas.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-5 py-2.5 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Limpiar</a>
        @endif
    </form>

    @if ($tiendas->isEmpty())
        <p class="mt-8 rounded-3xl border border-arena bg-white p-8 text-center text-lg text-tinta/70 shadow-sm">Ninguna tienda coincide con esos filtros.</p>
    @else
        <div class="mt-8 hidden overflow-hidden rounded-3xl border border-arena bg-white shadow-sm lg:block">
            <table class="w-full text-left">
                <caption class="sr-only">Listado de tiendas de artesanos</caption>
                <thead>
                    <tr class="border-b border-arena bg-crema/70 text-sm tracking-wide text-tinta/60 uppercase">
                        <th scope="col" class="px-5 py-4 font-bold">Tienda</th>
                        <th scope="col" class="px-5 py-4 font-bold">Dueño</th>
                        <th scope="col" class="px-5 py-4 font-bold">Plan</th>
                        <th scope="col" class="px-5 py-4 font-bold">Productos</th>
                        <th scope="col" class="px-5 py-4 font-bold">Estado</th>
                        <th scope="col" class="px-5 py-4 font-bold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-arena/70">
                    @foreach ($tiendas as $tienda)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $tienda->nombre }}</p>
                                <p class="text-sm text-tinta/60">{{ $tienda->localidad ?? 'Sin localidad' }} · /tienda/{{ $tienda->slug }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p>{{ $tienda->usuario?->name }}</p>
                                <p class="text-sm break-all text-tinta/60">{{ $tienda->usuario?->email }}</p>
                            </td>
                            <td class="px-5 py-4"><span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ $planes[$tienda->plan]['nombre'] ?? $tienda->plan_formateado }}</span></td>
                            <td class="px-5 py-4 text-tinta/75">{{ $tienda->productos_count }} en total · {{ $tienda->productos_activos }} activos</td>
                            <td class="px-5 py-4">
                                @if ($tienda->activa)
                                    <span class="rounded-full bg-oliva-suave px-3 py-1 text-sm font-bold text-oliva-oscuro">Activa</span>
                                @else
                                    <span class="rounded-full bg-terracota-suave px-3 py-1 text-sm font-bold text-terracota-oscuro">Inactiva</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($tienda->activa)
                                        <a href="{{ route('tienda.mostrar', $tienda->slug) }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Ver pública</a>
                                    @endif
                                    <a href="{{ route('administracion.tiendas.editar', $tienda) }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Editar</a>
                                    <form method="POST" action="{{ route('administracion.tiendas.alternar', $tienda) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">{{ $tienda->activa ? 'Desactivar' : 'Activar' }}</button>
                                    </form>
                                    @php
                                        $detalleBorrado = 'Se eliminará la tienda «'.$tienda->nombre.'» y también sus '.$tienda->productos_count.' productos. Esta acción no se puede deshacer.';
                                    @endphp
                                    <form method="POST" action="{{ route('administracion.tiendas.eliminar', $tienda) }}" onsubmit="return confirm({{ Js::from($detalleBorrado) }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-terracota-oscuro transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8 grid gap-4 lg:hidden">
            @foreach ($tiendas as $tienda)
                <article class="rounded-3xl border border-arena bg-white p-5 shadow-sm">
                    <h2 class="font-titulares text-xl font-semibold">{{ $tienda->nombre }}</h2>
                    <p class="mt-1 text-sm text-tinta/60">{{ $tienda->localidad ?? 'Sin localidad' }} · {{ $tienda->usuario?->name }}</p>
                    <p class="mt-3 flex flex-wrap gap-2">
                        <span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ $planes[$tienda->plan]['nombre'] ?? $tienda->plan_formateado }}</span>
                        @if ($tienda->activa)
                            <span class="rounded-full bg-oliva-suave px-3 py-1 text-sm font-bold text-oliva-oscuro">Activa</span>
                        @else
                            <span class="rounded-full bg-terracota-suave px-3 py-1 text-sm font-bold text-terracota-oscuro">Inactiva</span>
                        @endif
                    </p>
                    <p class="mt-3 text-tinta/75">{{ $tienda->productos_count }} productos en total · {{ $tienda->productos_activos }} activos</p>
                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-arena/70 pt-4">
                        @if ($tienda->activa)
                            <a href="{{ route('tienda.mostrar', $tienda->slug) }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Ver pública</a>
                        @endif
                        <a href="{{ route('administracion.tiendas.editar', $tienda) }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Editar</a>
                        <form method="POST" action="{{ route('administracion.tiendas.alternar', $tienda) }}">
                            @csrf
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">{{ $tienda->activa ? 'Desactivar' : 'Activar' }}</button>
                        </form>
                        @php
                            $detalleBorrado = 'Se eliminará la tienda «'.$tienda->nombre.'» y también sus '.$tienda->productos_count.' productos. Esta acción no se puede deshacer.';
                        @endphp
                        <form method="POST" action="{{ route('administracion.tiendas.eliminar', $tienda) }}" onsubmit="return confirm({{ Js::from($detalleBorrado) }})">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-terracota-oscuro transition hover:bg-terracota-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Eliminar</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
