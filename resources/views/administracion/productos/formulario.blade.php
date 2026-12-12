@extends('administracion.plantilla')

@section('titulo', $producto->exists ? 'Editar producto' : 'Crear producto')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración · Productos
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">{{ $producto->exists ? 'Editar producto' : 'Crear producto' }}</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ $producto->exists ? route('administracion.productos.actualizar', $producto) : route('administracion.productos.guardar') }}" class="mt-10 grid max-w-5xl gap-8 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
        @csrf
        @if ($producto->exists)
            @method('PATCH')
        @endif

        <div class="space-y-6 rounded-3xl border border-arena bg-white p-6 shadow-sm sm:p-8">
            <div>
                <label for="nombre" class="font-semibold">Nombre</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $producto->nombre) }}" required maxlength="255" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
                @error('nombre')
                    <p id="error-nombre" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="font-semibold">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="5" maxlength="2000" class="mt-1.5 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('descripcion') aria-invalid="true" aria-describedby="error-descripcion" @enderror>{{ old('descripcion', $producto->descripcion) }}</textarea>
                @error('descripcion')
                    <p id="error-descripcion" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 sm:grid-cols-3">
                <div>
                    <label for="categoria_id" class="font-semibold">Categoría</label>
                    <select id="categoria_id" name="categoria_id" required class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('categoria_id') aria-invalid="true" aria-describedby="error-categoria" @enderror>
                        <option value="">Elige una</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $producto->categoria_id) === (string) $categoria->id)>{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                    @error('categoria_id')
                        <p id="error-categoria" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="precio" class="font-semibold">Precio en euros</label>
                    <input id="precio" name="precio" type="text" inputmode="decimal" value="{{ old('precio', $precioTexto) }}" required placeholder="18,50" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('precio') aria-invalid="true" aria-describedby="error-precio" @enderror>
                    @error('precio')
                        <p id="error-precio" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="existencias" class="font-semibold">Existencias</label>
                    <input id="existencias" name="existencias" type="number" min="0" max="100000" step="1" value="{{ old('existencias', $producto->existencias) }}" required class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('existencias') aria-invalid="true" aria-describedby="error-existencias" @enderror>
                    @error('existencias')
                        <p id="error-existencias" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <label for="activo" class="flex min-h-12 cursor-pointer items-center gap-3 rounded-2xl bg-crema px-4 py-3">
                <input id="activo" name="activo" type="checkbox" value="1" @checked(old('activo', $producto->activo)) class="h-5 w-5 shrink-0 accent-terracota">
                <span><strong class="font-semibold">Activo en el catálogo</strong><br><span class="text-sm text-tinta/65">Si lo desactivas, dejará de verse en la tienda sin borrarse.</span></span>
            </label>
        </div>

        <div class="space-y-6">
            <div class="rounded-3xl border border-arena bg-white p-6 shadow-sm">
                <h2 class="font-titulares text-2xl font-semibold">Foto del producto</h2>
                @if ($producto->imagen)
                    <img src="{{ asset($producto->imagen) }}" alt="Foto actual de {{ $producto->nombre }}" class="mt-4 aspect-[4/3] w-full rounded-2xl object-cover ring-1 ring-arena">
                    <p class="mt-3 text-sm text-tinta/65">Si no subes otra, se mantiene esta foto.</p>
                @else
                    <p class="mt-3 text-tinta/70">Este producto todavía no tiene foto.</p>
                @endif
                <label for="imagen" class="mt-5 block font-semibold">Subir foto nueva</label>
                <input id="imagen" name="imagen" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-1.5 w-full rounded-2xl border border-arena bg-white px-4 py-3 text-base file:mr-3 file:rounded-full file:border-0 file:bg-crema file:px-4 file:py-2 file:font-semibold file:text-terracota-oscuro focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('imagen') aria-invalid="true" aria-describedby="error-imagen" @enderror>
                <p class="mt-2 text-sm text-tinta/60">JPG, PNG o WebP, máximo 2 MB.</p>
                @error('imagen')
                    <p id="error-imagen" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="submit" class="inline-flex min-h-12 flex-1 items-center justify-center boton-principal rounded-full px-6 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $producto->exists ? 'Guardar cambios' : 'Crear producto' }}</button>
                <a href="{{ route('administracion.productos.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-6 py-3 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cancelar</a>
            </div>
        </div>
    </form>
@endsection
