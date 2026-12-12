@extends('artesano.plantilla')

@section('titulo', 'Mi plan')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Mi plan
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">Plan de {{ $tienda->nombre }}</h1>
    <p class="mt-3 max-w-3xl text-lg leading-relaxed text-tinta/70">
        Estás en el plan <strong class="text-tinta">{{ $tienda->plan_formateado }}</strong> con {{ $totalProductos }} {{ $totalProductos === 1 ? 'producto' : 'productos' }} en tu tienda.
        @if ($tienda->plan_actualizado_en)
            Último cambio de plan: {{ $tienda->plan_actualizado_en->translatedFormat('d \d\e F \d\e Y') }}.
        @endif
    </p>
    <p class="mt-4 max-w-3xl rounded-2xl border border-arena bg-white px-5 py-4 leading-relaxed text-tinta/75">
        ArteLocal está en fase de pruebas: el cambio de plan se aplica al momento y <strong class="text-tinta">sin cobro</strong>. El pago real de los planes de pago llegará con Stripe, y te avisaremos antes de cobrar nada.
    </p>

    <div class="mt-10 grid items-stretch gap-6 md:grid-cols-3">
        @foreach ($planes as $clave => $plan)
            @php
                $esActual = $tienda->plan === $clave;
                $sobran = $plan['limite'] !== null ? max(0, $totalProductos - $plan['limite']) : 0;
            @endphp
            <article class="relative flex h-full flex-col rounded-3xl border {{ $esActual ? 'border-2 border-terracota bg-gradient-to-b from-white via-crema/60 to-terracota-suave/50 shadow-[0_32px_56px_-24px_rgb(140_59_26/0.6)]' : 'border-arena bg-white' }} p-6 transition duration-300 hover:-translate-y-1 sm:p-8">
                @if ($esActual)
                    <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-br from-terracota-claro to-terracota px-4 py-1 text-sm font-bold whitespace-nowrap text-white shadow-md shadow-terracota/30">Tu plan actual</span>
                @endif
                <h2 class="font-titulares text-2xl font-semibold {{ $esActual ? 'text-terracota-oscuro' : '' }}">{{ $plan['nombre'] }}</h2>
                <p class="mt-5"><span class="font-titulares text-5xl font-bold">{{ $plan['precio'] }} €</span><span class="text-tinta/60"> /mes</span></p>
                <p class="mt-3 leading-relaxed text-tinta/70">{{ $plan['descripcion'] }}</p>
                <ul class="mt-7 flex-1 space-y-3 border-t border-arena/80 pt-7 text-tinta/80">
                    <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>{{ $plan['limite'] === null ? 'Productos ilimitados' : 'Hasta '.$plan['limite'].' productos' }}</li>
                    <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Página pública de tu tienda</li>
                    <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span>Visibilidad en el directorio de tiendas</li>
                </ul>
                @if ($esActual)
                    <p class="mt-9 rounded-full bg-crema px-6 py-3 text-center font-semibold text-tinta/70 ring-1 ring-arena" aria-current="true">Plan actual</p>
                @elseif ($sobran > 0)
                    <p class="mt-9 rounded-2xl bg-terracota-suave px-5 py-4 text-center font-medium text-terracota-oscuro">Tienes {{ $totalProductos }} productos y este plan permite {{ $plan['limite'] }}: te sobran {{ $sobran }}. Retira los que no necesites para poder bajar.</p>
                @else
                    <form method="POST" action="{{ route('mi-tienda.plan.actualizar') }}" class="mt-9" onsubmit="return confirm('¿Cambiar tu tienda al plan {{ $plan['nombre'] }}? En esta fase de pruebas no se te cobrará nada.')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="plan" value="{{ $clave }}">
                        <button type="submit" class="w-full rounded-full {{ $plan['precio'] > 0 ? 'boton-principal text-white shadow-md shadow-terracota/25 hover:bg-terracota-oscuro' : 'border-2 border-terracota text-terracota hover:bg-terracota-suave' }} px-6 py-3 font-semibold transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cambiar a {{ $plan['nombre'] }}</button>
                    </form>
                @endif
            </article>
        @endforeach
    </div>
@endsection
