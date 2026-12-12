@extends('artesano.plantilla')

@section('titulo', $tienda->exists ? 'Datos de mi tienda' : 'Crear mi tienda')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Mi tienda
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">{{ $tienda->exists ? 'Datos de mi tienda' : 'Crear mi tienda' }}</h1>
    @if (! $tienda->exists)
        <p class="mt-3 max-w-2xl text-lg text-tinta/70">Ponle nombre a tu taller y empieza con el plan Semilla: hasta 10 productos, sin coste. Al crearla, tu cuenta pasará a ser de artesano.</p>
    @else
        <p class="mt-3 max-w-2xl text-lg text-tinta/70">Plan {{ $tienda->plan_formateado }}. Si cambias el nombre, también cambiará la dirección de tu página pública.</p>
    @endif

    <form method="POST" action="{{ $tienda->exists ? route('mi-tienda.tienda.actualizar') : route('mi-tienda.guardar') }}" class="mt-10 max-w-3xl space-y-6 rounded-3xl border border-arena bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($tienda->exists)
            @method('PATCH')
        @endif

        <div>
            <label for="nombre" class="font-semibold">Nombre de la tienda</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $tienda->nombre) }}" required maxlength="255" placeholder="Por ejemplo, Alfarería La Vega" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
            @error('nombre')
                <p id="error-nombre" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="descripcion" class="font-semibold">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="5" maxlength="2000" placeholder="Cuenta qué haces, cómo trabajas y qué hace especiales tus piezas." class="mt-1.5 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('descripcion') aria-invalid="true" aria-describedby="error-descripcion" @enderror>{{ old('descripcion', $tienda->descripcion) }}</textarea>
            @error('descripcion')
                <p id="error-descripcion" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="localidad" class="font-semibold">Localidad</label>
            <input id="localidad" name="localidad" type="text" value="{{ old('localidad', $tienda->localidad) }}" maxlength="255" placeholder="Por ejemplo, Sevilla" autocomplete="address-level2" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('localidad') aria-invalid="true" aria-describedby="error-localidad" @enderror>
            @error('localidad')
                <p id="error-localidad" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
        </div>

        @if ($tienda->exists)
            <label for="activa" class="flex min-h-12 cursor-pointer items-center gap-3 rounded-2xl bg-crema px-4 py-3">
                <input id="activa" name="activa" type="checkbox" value="1" @checked(old('activa', $tienda->activa)) class="h-5 w-5 shrink-0 accent-terracota">
                <span><strong class="font-semibold">Tienda activa</strong><br><span class="text-sm text-tinta/65">Si la desactivas, tu página pública dejará de verse sin borrarse nada.</span></span>
            </label>
        @endif

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="inline-flex min-h-12 flex-1 items-center justify-center boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $tienda->exists ? 'Guardar cambios' : 'Crear mi tienda' }}</button>
            <a href="{{ $tienda->exists ? route('mi-tienda.resumen') : route('cuenta') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-6 py-3 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cancelar</a>
        </div>
    </form>
@endsection
