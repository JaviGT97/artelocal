<div>
    <label for="nombre_completo" class="block text-sm font-semibold text-tinta">Nombre de quien recibe</label>
    <input id="nombre_completo" name="nombre_completo" type="text" autocomplete="name" placeholder="Ej. Lucía Artesana" required value="{{ old('nombre_completo', $direccion->nombre_completo ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('nombre_completo') border-red-400 @enderror">
    @error('nombre_completo')
        <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
    @enderror
</div>
<div class="grid gap-5 sm:grid-cols-3">
    <div class="sm:col-span-2">
        <label for="calle" class="block text-sm font-semibold text-tinta">Calle</label>
        <input id="calle" name="calle" type="text" autocomplete="street-address" placeholder="Ej. Calle de las Flores" required value="{{ old('calle', $direccion->calle ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('calle') border-red-400 @enderror">
        @error('calle')
            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="numero" class="block text-sm font-semibold text-tinta">Número</label>
        <input id="numero" name="numero" type="text" placeholder="Ej. 12" required value="{{ old('numero', $direccion->numero ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('numero') border-red-400 @enderror">
        @error('numero')
            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="piso" class="block text-sm font-semibold text-tinta">Piso y puerta <span class="font-normal text-tinta/55">(opcional)</span></label>
        <input id="piso" name="piso" type="text" autocomplete="address-line2" placeholder="Ej. 3º A" value="{{ old('piso', $direccion->piso ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('piso') border-red-400 @enderror">
        @error('piso')
            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="codigo_postal" class="block text-sm font-semibold text-tinta">Código postal</label>
        <input id="codigo_postal" name="codigo_postal" type="text" autocomplete="postal-code" inputmode="numeric" maxlength="5" placeholder="Ej. 41001" required value="{{ old('codigo_postal', $direccion->codigo_postal ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('codigo_postal') border-red-400 @enderror">
        @error('codigo_postal')
            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="localidad" class="block text-sm font-semibold text-tinta">Localidad</label>
        <input id="localidad" name="localidad" type="text" autocomplete="address-level2" placeholder="Ej. Sevilla" required value="{{ old('localidad', $direccion->localidad ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('localidad') border-red-400 @enderror">
        @error('localidad')
            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="provincia" class="block text-sm font-semibold text-tinta">Provincia</label>
        <input id="provincia" name="provincia" type="text" autocomplete="address-level1" placeholder="Ej. Sevilla" required value="{{ old('provincia', $direccion->provincia ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('provincia') border-red-400 @enderror">
        @error('provincia')
            <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
<div>
    <label for="telefono" class="block text-sm font-semibold text-tinta">Teléfono</label>
    <input id="telefono" name="telefono" type="tel" autocomplete="tel" placeholder="Ej. 600 123 123" required value="{{ old('telefono', $direccion->telefono ?? '') }}" class="mt-2 w-full campo-formulario rounded-2xl border border-arena bg-white px-4 py-3 text-base text-tinta sm:text-sm shadow-sm transition placeholder:text-tinta/35 focus:border-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota/40 @error('telefono') border-red-400 @enderror">
    @error('telefono')
        <p class="mt-2 text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
    @enderror
</div>
<div class="flex items-start gap-3">
    <input id="predeterminada" name="predeterminada" type="checkbox" value="1" @checked(old('predeterminada', $direccion->predeterminada ?? false)) class="mt-1 h-5 w-5 shrink-0 rounded border-arena text-terracota focus:outline-2 focus:outline-offset-2 focus:outline-terracota">
    <label for="predeterminada" class="text-sm font-semibold text-tinta">Usar como dirección predeterminada</label>
</div>
