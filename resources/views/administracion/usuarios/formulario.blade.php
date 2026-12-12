@extends('administracion.plantilla')

@section('titulo', $usuario ? 'Editar usuario' : 'Crear usuario')

@section('contenido')
    <p class="flex items-center gap-3 text-sm font-bold tracking-widest text-terracota uppercase">
        <span class="h-px w-10 bg-terracota" aria-hidden="true"></span>
        Administración · Usuarios
    </p>
    <h1 class="mt-4 font-titulares text-4xl font-bold tracking-tight sm:text-5xl">{{ $usuario ? 'Editar usuario' : 'Crear usuario' }}</h1>
    <p class="mt-3 max-w-2xl text-lg text-tinta/70">{{ $usuario ? 'Actualiza sus datos y su rol. La contraseña solo cambia si escribes una nueva.' : 'Crea la cuenta con su rol y una contraseña inicial que la persona podrá cambiar desde su perfil.' }}</p>

    <form method="POST" action="{{ $usuario ? route('administracion.usuarios.actualizar', $usuario) : route('administracion.usuarios.guardar') }}" class="mt-10 max-w-3xl space-y-6 rounded-3xl border border-arena bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($usuario)
            @method('PATCH')
        @endif

        <div>
            <label for="nombre" class="font-semibold">Nombre</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $usuario?->name) }}" required maxlength="255" autocomplete="name" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
            @error('nombre')
                <p id="error-nombre" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="correo" class="font-semibold">Correo electrónico</label>
            <input id="correo" name="correo" type="email" value="{{ old('correo', $usuario?->email) }}" required maxlength="255" autocomplete="email" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('correo') aria-invalid="true" aria-describedby="error-correo" @enderror>
            @error('correo')
                <p id="error-correo" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="rol" class="font-semibold">Rol</label>
            <select id="rol" name="rol" required class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('rol') aria-invalid="true" aria-describedby="error-rol" @enderror>
                <option value="cliente" @selected(old('rol', $usuario?->rol) === 'cliente')>Cliente</option>
                <option value="artesano" @selected(old('rol', $usuario?->rol) === 'artesano')>Artesano</option>
                <option value="administrador" @selected(old('rol', $usuario?->rol) === 'administrador')>Administrador</option>
            </select>
            @error('rol')
                <p id="error-rol" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="contrasena" class="font-semibold">{{ $usuario ? 'Nueva contraseña (opcional)' : 'Contraseña inicial' }}</label>
                <input id="contrasena" name="contrasena" type="password" autocomplete="new-password" @if (! $usuario) required @endif minlength="8" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40" @error('contrasena') aria-invalid="true" aria-describedby="error-contrasena" @enderror>
                @error('contrasena')
                    <p id="error-contrasena" class="mt-1.5 font-medium text-terracota-oscuro" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="contrasena_confirmation" class="font-semibold">Repite la contraseña</label>
                <input id="contrasena_confirmation" name="contrasena_confirmation" type="password" autocomplete="new-password" @if (! $usuario) required @endif minlength="8" class="mt-1.5 min-h-12 w-full rounded-2xl border border-arena bg-white px-4 py-2.5 text-base focus:border-terracota focus:outline-2 focus:outline-terracota/40">
            </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="inline-flex min-h-12 items-center justify-center boton-principal rounded-full px-7 py-3 font-semibold text-white shadow-md shadow-terracota/25 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">{{ $usuario ? 'Guardar cambios' : 'Crear usuario' }}</button>
            <a href="{{ route('administracion.usuarios.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-arena bg-white px-6 py-3 font-semibold text-tinta/80 transition hover:text-terracota focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">Cancelar</a>
        </div>
    </form>
@endsection
