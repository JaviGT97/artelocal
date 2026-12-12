@extends('administracion.plantilla')

@section('titulo', $categoria->exists ? 'Editar categoría' : 'Crear categoría')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración · Categorías
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">{{ $categoria->exists ? 'Editar categoría' : 'Crear categoría' }}</h1>
    <p class="mt-3 max-w-2xl text-lg text-tinta/70">La dirección de la categoría en la tienda se genera sola desde el nombre, sin acentos ni espacios.</p>

    <form method="POST" action="{{ $categoria->exists ? route('administracion.categorias.actualizar', $categoria) : route('administracion.categorias.guardar') }}" class="mt-10 max-w-3xl space-y-6 rounded-3xl border border-arena bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($categoria->exists)
            @method('PATCH')
        @endif

        <div>
            <label for="nombre" class="font-semibold">Nombre</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $categoria->nombre) }}" required maxlength="255" placeholder="Por ejemplo, Cerámica" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
            @error('nombre')
                <p id="error-nombre" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
            @if ($categoria->exists)
                <p class="mt-2 text-sm text-tinta/60">Dirección actual: /catalogo?categoria={{ $categoria->slug }}</p>
            @endif
        </div>

        <div>
            <label for="descripcion" class="font-semibold">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" maxlength="2000" class="mt-1.5 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('descripcion') aria-invalid="true" aria-describedby="error-descripcion" @enderror>{{ old('descripcion', $categoria->descripcion) }}</textarea>
            @error('descripcion')
                <p id="error-descripcion" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="inline-flex min-h-12 flex-1 items-center justify-center boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota sm:flex-none">{{ $categoria->exists ? 'Guardar cambios' : 'Crear categoría' }}</button>
            <a href="{{ route('administracion.categorias.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-6 py-3 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cancelar</a>
        </div>
    </form>
@endsection
