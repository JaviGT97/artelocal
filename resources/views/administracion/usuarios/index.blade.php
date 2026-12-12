@extends('administracion.plantilla')

@section('titulo', 'Usuarios')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Usuarios</h1>
    <p class="mt-3 max-w-2xl text-lg text-tinta/70">Crea, edita y elimina cuentas y cambia su rol. Nadie puede eliminarse a sí mismo, quitarse el rol de administrador ni dejar la tienda sin administradores.</p>

    <div class="mt-8">
        <a href="{{ route('administracion.usuarios.crear') }}" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-7 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Nuevo usuario</a>
    </div>

    <form method="GET" action="{{ route('administracion.usuarios.index') }}" class="mt-8 flex max-w-3xl flex-wrap items-end gap-3 rounded-3xl border border-arena bg-white p-5 shadow-sm" role="search">
        <div class="min-w-56 flex-1">
            <label for="buscar" class="font-semibold">Buscar por nombre o correo</label>
            <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" placeholder="Por ejemplo, lucia@ejemplo.es" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
        </div>
        <button type="submit" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-6 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Buscar</button>
        @if ($buscar !== '')
            <a href="{{ route('administracion.usuarios.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-5 py-2.5 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Limpiar</a>
        @endif
    </form>

    @if ($usuarios->isEmpty())
        <p class="mt-8 rounded-3xl border border-arena bg-white p-8 text-center text-lg text-tinta/70 shadow-sm">Ningún usuario coincide con esa búsqueda.</p>
    @else
        <div class="mt-8 hidden overflow-hidden rounded-3xl border border-arena bg-white shadow-sm md:block">
            <table class="w-full text-left">
                <caption class="sr-only">Listado de usuarios registrados</caption>
                <thead>
                    <tr class="border-b border-arena bg-crema/70 text-sm tracking-wide text-tinta/60 uppercase">
                        <th scope="col" class="px-5 py-4 font-bold">Usuario</th>
                        <th scope="col" class="px-5 py-4 font-bold">Registrado</th>
                        <th scope="col" class="px-5 py-4 font-bold">Rol actual</th>
                        <th scope="col" class="px-5 py-4 font-bold">Cambiar rol</th>
                        <th scope="col" class="px-5 py-4 font-bold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-arena/70">
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $usuario->name }}@if ($usuario->id === auth()->id()) <span class="text-sm font-medium text-tinta/55">(tú)</span>@endif</p>
                                <p class="text-sm break-all text-tinta/60">{{ $usuario->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-tinta/75">{{ $usuario->created_at?->format('d/m/Y') }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ ucfirst($usuario->rol) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('administracion.usuarios.rol', $usuario) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="rol-{{ $usuario->id }}">Rol de {{ $usuario->name }}</label>
                                    <select id="rol-{{ $usuario->id }}" name="rol" class="min-h-11 rounded-full border border-arena bg-white px-4 py-2 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                                        <option value="cliente" @selected($usuario->rol === 'cliente')>Cliente</option>
                                        <option value="artesano" @selected($usuario->rol === 'artesano')>Artesano</option>
                                        <option value="administrador" @selected($usuario->rol === 'administrador')>Administrador</option>
                                    </select>
                                    <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Guardar</button>
                                </form>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('administracion.usuarios.editar', $usuario) }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Editar</a>
                                    @php
                                        $detalleBorrado = 'Se eliminará la cuenta de '.$usuario->name.'.';
                                        if ($usuario->tienda) {
                                            $detalleBorrado .= ' También se borrarán su tienda «'.$usuario->tienda->nombre.'» y los productos de esa tienda.';
                                        }
                                        if ($usuario->direcciones_count > 0) {
                                            $detalleBorrado .= ' También se borrarán sus '.$usuario->direcciones_count.' direcciones.';
                                        }
                                        $detalleBorrado .= ' Esta acción no se puede deshacer.';
                                    @endphp
                                    <form method="POST" action="{{ route('administracion.usuarios.eliminar', $usuario) }}" onsubmit="return confirm({{ Js::from($detalleBorrado) }})">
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

        <div class="mt-8 grid gap-4 md:hidden">
            @foreach ($usuarios as $usuario)
                <article class="rounded-3xl border border-arena bg-white p-5 shadow-sm">
                    <h2 class="font-titulares text-xl font-semibold">{{ $usuario->name }}@if ($usuario->id === auth()->id()) <span class="text-sm font-medium text-tinta/55">(tú)</span>@endif</h2>
                    <p class="mt-1 text-sm break-all text-tinta/60">{{ $usuario->email }} · desde {{ $usuario->created_at?->format('d/m/Y') }}</p>
                    <p class="mt-3"><span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ ucfirst($usuario->rol) }}</span></p>
                    <form method="POST" action="{{ route('administracion.usuarios.rol', $usuario) }}" class="mt-4 flex flex-wrap items-center gap-2 border-t border-arena/70 pt-4">
                        @csrf
                        @method('PATCH')
                        <label class="sr-only" for="rol-movil-{{ $usuario->id }}">Rol de {{ $usuario->name }}</label>
                        <select id="rol-movil-{{ $usuario->id }}" name="rol" class="min-h-11 flex-1 rounded-full border border-arena bg-white px-4 py-2 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                            <option value="cliente" @selected($usuario->rol === 'cliente')>Cliente</option>
                            <option value="artesano" @selected($usuario->rol === 'artesano')>Artesano</option>
                            <option value="administrador" @selected($usuario->rol === 'administrador')>Administrador</option>
                        </select>
                        <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-terracota transition hover:bg-crema focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracota">Guardar</button>
                    </form>
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <a href="{{ route('administracion.usuarios.editar', $usuario) }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Editar</a>
                        @php
                            $detalleBorrado = 'Se eliminará la cuenta de '.$usuario->name.'.';
                            if ($usuario->tienda) {
                                $detalleBorrado .= ' También se borrarán su tienda «'.$usuario->tienda->nombre.'» y los productos de esa tienda.';
                            }
                            if ($usuario->direcciones_count > 0) {
                                $detalleBorrado .= ' También se borrarán sus '.$usuario->direcciones_count.' direcciones.';
                            }
                            $detalleBorrado .= ' Esta acción no se puede deshacer.';
                        @endphp
                        <form method="POST" action="{{ route('administracion.usuarios.eliminar', $usuario) }}" onsubmit="return confirm({{ Js::from($detalleBorrado) }})">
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
