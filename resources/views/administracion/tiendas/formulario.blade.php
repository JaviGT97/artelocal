@extends('administracion.plantilla')

@section('titulo', $tienda ? 'Editar tienda' : 'Crear tienda')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración · Tiendas
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">{{ $tienda ? 'Editar tienda' : 'Crear tienda' }}</h1>
    <p class="mt-3 max-w-2xl text-lg text-tinta/70">{{ $tienda ? 'Corrige sus datos, su plan o su dueño. Si cambias el nombre, la dirección pública se regenera sin colisiones.' : 'Asigna la tienda a una persona sin tienda. Si era cliente, pasará a artesano al crearla.' }}</p>

    @if ($usuariosDisponibles->isEmpty())
        <p class="mt-10 max-w-3xl rounded-3xl border border-arena bg-white p-8 text-lg text-tinta/70 shadow-sm">No hay personas disponibles sin tienda. Crea antes un usuario desde el apartado Usuarios.</p>
    @else
        <form method="POST" action="{{ $tienda ? route('administracion.tiendas.actualizar', $tienda) : route('administracion.tiendas.guardar') }}" class="mt-10 max-w-3xl space-y-6 rounded-3xl border border-arena bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @if ($tienda)
                @method('PATCH')
            @endif

            <div>
                <label for="usuario_id" class="font-semibold">Dueño de la tienda</label>
                <select id="usuario_id" name="usuario_id" required class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('usuario_id') aria-invalid="true" aria-describedby="error-usuario" @enderror>
                    <option value="">Elige una persona</option>
                    @foreach ($usuariosDisponibles as $usuarioDisponible)
                        <option value="{{ $usuarioDisponible->id }}" @selected((int) old('usuario_id', $tienda?->user_id) === $usuarioDisponible->id)>{{ $usuarioDisponible->name }} · {{ $usuarioDisponible->email }} · {{ ucfirst($usuarioDisponible->rol) }}</option>
                    @endforeach
                </select>
                @error('usuario_id')
                    <p id="error-usuario" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nombre" class="font-semibold">Nombre de la tienda</label>
                <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $tienda?->nombre) }}" required maxlength="255" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
                @error('nombre')
                    <p id="error-nombre" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="font-semibold">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="4" maxlength="2000" class="mt-1.5 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('descripcion') aria-invalid="true" aria-describedby="error-descripcion" @enderror>{{ old('descripcion', $tienda?->descripcion) }}</textarea>
                @error('descripcion')
                    <p id="error-descripcion" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="localidad" class="font-semibold">Localidad</label>
                    <input id="localidad" name="localidad" type="text" value="{{ old('localidad', $tienda?->localidad) }}" maxlength="255" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('localidad') aria-invalid="true" aria-describedby="error-localidad" @enderror>
                    @error('localidad')
                        <p id="error-localidad" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="plan" class="font-semibold">Plan</label>
                    <select id="plan" name="plan" required class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('plan') aria-invalid="true" aria-describedby="error-plan" @enderror>
                        @foreach ($planes as $clavePlan => $datosPlan)
                            <option value="{{ $clavePlan }}" @selected(old('plan', $tienda?->plan ?? 'semilla') === $clavePlan)>{{ $datosPlan['nombre'] }} · {{ $datosPlan['precio'] }} €/mes · {{ $datosPlan['limite'] === null ? 'productos ilimitados' : 'hasta '.$datosPlan['limite'].' productos' }}</option>
                        @endforeach
                    </select>
                    @error('plan')
                        <p id="error-plan" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <label class="flex min-h-12 items-center gap-3 rounded-2xl bg-crema px-4 py-3 font-semibold">
                <input type="checkbox" name="activa" value="1" @checked(old('activa', $tienda?->activa ?? true)) class="h-5 w-5 accent-terracota">
                Tienda activa y visible en el directorio
            </label>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-7 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $tienda ? 'Guardar cambios' : 'Crear tienda' }}</button>
                <a href="{{ route('administracion.tiendas.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-6 py-3 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cancelar</a>
            </div>
        </form>
    @endif
@endsection
