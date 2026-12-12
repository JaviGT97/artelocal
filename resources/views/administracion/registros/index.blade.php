@extends('administracion.plantilla')

@section('titulo', 'Registros de actividad')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Registros de actividad</h1>
    <p class="mt-3 max-w-3xl text-lg text-tinta/70">Todo lo importante que pasa en ArteLocal, de un vistazo y con detalle: quién hizo qué, sobre qué y cuándo. Nunca se guardan contraseñas, tokens ni datos de tarjeta.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-3xl border border-arena bg-white p-6 shadow-sm">
            <p class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Hoy</p>
            <p class="mt-2 font-titulares text-4xl font-bold">{{ $totalHoy }}</p>
            <p class="mt-1 text-tinta/65">acciones registradas</p>
        </article>
        <article class="rounded-3xl border border-arena bg-white p-6 shadow-sm">
            <p class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Últimos 7 días</p>
            <p class="mt-2 font-titulares text-4xl font-bold">{{ $totalSieteDias }}</p>
            <p class="mt-1 text-tinta/65">acciones registradas</p>
        </article>
        <article class="rounded-3xl border border-arena bg-white p-6 shadow-sm">
            <p class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Por acción · 7 días</p>
            <ul class="mt-3 space-y-1.5">
                @forelse ($porAccion as $claveAccion => $totalAccion)
                    <li class="flex items-center justify-between gap-3"><span>{{ $acciones[$claveAccion] ?? $claveAccion }}</span><strong>{{ $totalAccion }}</strong></li>
                @empty
                    <li class="text-tinta/65">Sin actividad esta semana.</li>
                @endforelse
            </ul>
        </article>
        <article class="rounded-3xl border border-arena bg-white p-6 shadow-sm">
            <p class="text-sm font-bold tracking-wide text-tinta/55 uppercase">Por entidad · 7 días</p>
            <ul class="mt-3 space-y-1.5">
                @forelse ($porEntidad as $claveEntidad => $totalEntidad)
                    <li class="flex items-center justify-between gap-3"><span>{{ $entidades[$claveEntidad] ?? $claveEntidad }}</span><strong>{{ $totalEntidad }}</strong></li>
                @empty
                    <li class="text-tinta/65">Sin actividad esta semana.</li>
                @endforelse
            </ul>
        </article>
    </div>

    <form method="GET" action="{{ route('administracion.registros.index') }}" class="mt-8 flex max-w-5xl flex-wrap items-end gap-3 rounded-3xl border border-arena bg-white p-5 shadow-sm" role="search">
        <div class="min-w-56 flex-1">
            <label for="buscar" class="font-semibold">Buscar en la descripción o la persona</label>
            <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" placeholder="Por ejemplo, Alfarería o Javier" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
        </div>
        <div>
            <label for="accion" class="font-semibold">Acción</label>
            <select id="accion" name="accion" class="mt-1.5 min-h-12 rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                <option value="todas" @selected($accion === 'todas')>Todas</option>
                @foreach ($acciones as $claveAccion => $nombreAccion)
                    <option value="{{ $claveAccion }}" @selected($accion === $claveAccion)>{{ $nombreAccion }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="entidad" class="font-semibold">Entidad</label>
            <select id="entidad" name="entidad" class="mt-1.5 min-h-12 rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
                <option value="todas" @selected($entidad === 'todas')>Todas</option>
                @foreach ($entidades as $claveEntidad => $nombreEntidad)
                    <option value="{{ $claveEntidad }}" @selected($entidad === $claveEntidad)>{{ $nombreEntidad }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-6 py-2.5 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Filtrar</button>
        @if ($buscar !== '' || $accion !== 'todas' || $entidad !== 'todas')
            <a href="{{ route('administracion.registros.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-5 py-2.5 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Limpiar</a>
        @endif
    </form>

    @if ($registros->isEmpty())
        <p class="mt-8 rounded-3xl border border-arena bg-white p-8 text-center text-lg text-tinta/70 shadow-sm">Todavía no hay registros que coincidan. En cuanto pase algo importante en la tienda, aparecerá aquí.</p>
    @else
        <div class="mt-8 hidden overflow-hidden rounded-3xl border border-arena bg-white shadow-sm lg:block">
            <table class="w-full text-left">
                <caption class="sr-only">Registros de actividad de ArteLocal</caption>
                <thead>
                    <tr class="border-b border-arena bg-crema/70 text-sm tracking-wide text-tinta/60 uppercase">
                        <th scope="col" class="px-5 py-4 font-bold">Fecha y hora</th>
                        <th scope="col" class="px-5 py-4 font-bold">Persona</th>
                        <th scope="col" class="px-5 py-4 font-bold">Acción</th>
                        <th scope="col" class="px-5 py-4 font-bold">Entidad</th>
                        <th scope="col" class="px-5 py-4 font-bold">Descripción</th>
                        <th scope="col" class="px-5 py-4 font-bold">Detalle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-arena/70">
                    @foreach ($registros as $registro)
                        <tr>
                            <td class="px-5 py-4 whitespace-nowrap text-tinta/75">{{ $registro->created_at?->timezone('Europe/Madrid')->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">{{ $registro->usuario?->name ?? 'El sistema' }}</td>
                            <td class="px-5 py-4"><span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ $registro->accionFormateada() }}</span></td>
                            <td class="px-5 py-4 text-tinta/75">{{ $registro->entidadFormateada() }}@if ($registro->entidad_id) · #{{ $registro->entidad_id }}@endif</td>
                            <td class="px-5 py-4">{{ $registro->descripcion }}</td>
                            <td class="px-5 py-4"><a href="{{ route('administracion.registros.mostrar', $registro) }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Ver detalle</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8 grid gap-4 lg:hidden">
            @foreach ($registros as $registro)
                <article class="rounded-3xl border border-arena bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-tinta/60">{{ $registro->created_at?->timezone('Europe/Madrid')->format('d/m/Y H:i') }} · {{ $registro->usuario?->name ?? 'El sistema' }}</p>
                    <p class="mt-3 flex flex-wrap gap-2">
                        <span class="rounded-full bg-crema px-3 py-1 text-sm font-bold text-terracota-oscuro ring-1 ring-arena">{{ $registro->accionFormateada() }}</span>
                        <span class="rounded-full bg-oliva-suave px-3 py-1 text-sm font-bold text-oliva-oscuro">{{ $registro->entidadFormateada() }}@if ($registro->entidad_id) · #{{ $registro->entidad_id }}@endif</span>
                    </p>
                    <p class="mt-3 text-lg">{{ $registro->descripcion }}</p>
                    <a href="{{ route('administracion.registros.mostrar', $registro) }}" class="mt-3 inline-flex min-h-11 items-center rounded-full px-4 py-2 font-semibold text-oliva transition hover:bg-oliva-suave focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oliva">Ver detalle</a>
                </article>
            @endforeach
        </div>

        <nav class="mt-8 flex flex-wrap items-center gap-3" aria-label="Páginas de registros">
            @if ($registros->onFirstPage())
                <span class="inline-flex min-h-11 items-center rounded-full border border-arena bg-white px-5 py-2 font-semibold text-tinta/40">Anterior</span>
            @else
                <a href="{{ $registros->previousPageUrl() }}" class="inline-flex min-h-11 items-center rounded-full border border-arena bg-white px-5 py-2 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Anterior</a>
            @endif
            <span class="font-semibold text-tinta/70">Página {{ $registros->currentPage() }} de {{ $registros->lastPage() }} · {{ $registros->total() }} {{ $registros->total() === 1 ? 'registro' : 'registros' }}</span>
            @if ($registros->hasMorePages())
                <a href="{{ $registros->nextPageUrl() }}" class="inline-flex min-h-11 items-center rounded-full border border-arena bg-white px-5 py-2 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Siguiente</a>
            @else
                <span class="inline-flex min-h-11 items-center rounded-full border border-arena bg-white px-5 py-2 font-semibold text-tinta/40">Siguiente</span>
            @endif
        </nav>
    @endif
@endsection
