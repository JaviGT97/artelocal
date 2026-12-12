@extends('administracion.plantilla')

@section('titulo', 'Detalle del registro')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración · Registros
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Detalle del registro</h1>
    <p class="mt-3 max-w-3xl text-lg text-tinta/70">{{ $registro->descripcion }}</p>

    <dl class="mt-10 max-w-3xl space-y-5 rounded-3xl border border-arena bg-white p-6 shadow-sm sm:p-8">
        <div>
            <dt class="font-bold text-tinta/60">Fecha y hora</dt>
            <dd class="mt-1 text-lg">{{ $registro->created_at?->timezone('Europe/Madrid')->format('d/m/Y H:i:s') }} (Europe/Madrid)</dd>
        </div>
        <div>
            <dt class="font-bold text-tinta/60">Persona</dt>
            <dd class="mt-1 text-lg">{{ $registro->usuario?->name ?? 'El sistema' }}@if ($registro->usuario) · {{ $registro->usuario->email }}@endif</dd>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="font-bold text-tinta/60">Acción</dt>
                <dd class="mt-1 text-lg">{{ $registro->accionFormateada() }}</dd>
            </div>
            <div>
                <dt class="font-bold text-tinta/60">Entidad</dt>
                <dd class="mt-1 text-lg">{{ $registro->entidadFormateada() }}@if ($registro->entidad_id) · #{{ $registro->entidad_id }}@endif</dd>
            </div>
        </div>
        <div>
            <dt class="font-bold text-tinta/60">Dirección IP</dt>
            <dd class="mt-1 text-lg">{{ $registro->direccion_ip ?? 'No registrada' }}</dd>
        </div>
        <div>
            <dt class="font-bold text-tinta/60">Datos seguros del cambio</dt>
            <dd class="mt-2">
                @if (! empty($registro->datos))
                    <ul class="space-y-2 rounded-2xl bg-crema p-4">
                        @foreach ($registro->datos as $claveDato => $valorDato)
                            <li class="flex flex-wrap items-baseline justify-between gap-3">
                                <span class="font-semibold">{{ str_replace('_', ' ', $claveDato) }}</span>
                                <span class="break-all text-tinta/75">{{ is_array($valorDato) ? json_encode($valorDato, JSON_UNESCAPED_UNICODE) : (is_bool($valorDato) ? ($valorDato ? 'sí' : 'no') : $valorDato) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <span class="text-lg text-tinta/70">Sin datos adicionales.</span>
                @endif
            </dd>
        </div>
    </dl>

    <a href="{{ route('administracion.registros.index') }}" class="mt-8 inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-6 py-3 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Volver a los registros</a>
@endsection
