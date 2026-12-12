<aside data-panel-mapa data-revelar class="tarjeta-moderna overflow-hidden rounded-3xl border border-arena bg-white shadow-sm lg:sticky lg:top-28" aria-labelledby="titulo-mapa-direccion">
    <div class="border-b border-arena bg-gradient-to-br from-crema via-white to-oliva-suave/60 p-5 sm:p-6">
        <p class="flex items-center gap-3 text-xs font-bold tracking-widest text-terracota uppercase">
            <span class="h-px w-8 bg-terracota" aria-hidden="true"></span>
            Vista previa
        </p>
        <h2 id="titulo-mapa-direccion" class="mt-3 font-titulares text-2xl font-semibold tracking-tight text-tinta sm:text-3xl">Tu dirección en el mapa</h2>
        <p data-resumen-direccion class="mt-2 min-h-12 text-base leading-relaxed font-medium text-tinta/75" aria-live="polite">Escribe la calle y la localidad para preparar la vista previa.</p>
        <div class="mt-5">
            <div class="flex items-center justify-between gap-4 text-sm font-semibold text-tinta/75">
                <span>Dirección completada</span>
                <span data-texto-progreso>0 de 7 campos</span>
            </div>
            <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-arena" role="progressbar" aria-label="Progreso de la dirección" aria-valuemin="0" aria-valuemax="7" aria-valuenow="0" data-contenedor-progreso>
                <div data-barra-progreso class="h-full w-0 rounded-full bg-gradient-to-r from-oliva to-terracota transition-all duration-500"></div>
            </div>
            <ul class="mt-4 flex flex-wrap gap-2 text-sm font-semibold" aria-label="Partes de la dirección completadas">
                <li data-indicador="direccion" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-arena bg-white px-3 py-1.5 text-tinta/60"><span data-marca-indicador aria-hidden="true">○</span>Calle y número</li>
                <li data-indicador="localidad" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-arena bg-white px-3 py-1.5 text-tinta/60"><span data-marca-indicador aria-hidden="true">○</span>Localidad</li>
                <li data-indicador="contacto" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-arena bg-white px-3 py-1.5 text-tinta/60"><span data-marca-indicador aria-hidden="true">○</span>Contacto</li>
            </ul>
        </div>
    </div>

    <div class="p-5 sm:p-6">
        <div class="relative overflow-hidden rounded-3xl border border-arena bg-crema shadow-inner">
            <div data-consentimiento-mapa class="relative flex min-h-[23rem] items-center justify-center overflow-hidden px-6 py-10 text-center">
                <svg class="absolute inset-0 h-full w-full text-oliva/20" viewBox="0 0 640 420" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M-30 92 C110 58 205 142 342 112 S560 42 690 82" fill="none" stroke="currentColor" stroke-width="34" stroke-linecap="round"/>
                    <path d="M54 450 C118 318 92 238 196 164 S356 38 410 -30" fill="none" stroke="currentColor" stroke-width="28" stroke-linecap="round"/>
                    <path d="M-40 318 C138 282 250 354 398 306 S584 228 690 260" fill="none" stroke="currentColor" stroke-width="24" stroke-linecap="round"/>
                    <path d="M522 450 C492 330 560 252 516 154 S548 34 604 -30" fill="none" stroke="currentColor" stroke-width="22" stroke-linecap="round"/>
                    <path d="M-30 92 C110 58 205 142 342 112 S560 42 690 82" fill="none" stroke="#fff" stroke-width="3" stroke-dasharray="14 16" stroke-linecap="round"/>
                    <path d="M54 450 C118 318 92 238 196 164 S356 38 410 -30" fill="none" stroke="#fff" stroke-width="3" stroke-dasharray="14 16" stroke-linecap="round"/>
                    <path d="M-40 318 C138 282 250 354 398 306 S584 228 690 260" fill="none" stroke="#fff" stroke-width="3" stroke-dasharray="14 16" stroke-linecap="round"/>
                </svg>
                <div class="patron-puntos-suave absolute inset-0" aria-hidden="true"></div>
                <div class="relative mx-auto max-w-md rounded-3xl border border-white/80 bg-white/90 p-6 shadow-xl shadow-terracota/10 backdrop-blur-sm sm:p-7">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-terracota-claro to-terracota text-white shadow-lg shadow-terracota/30" aria-hidden="true">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </span>
                    <h3 class="mt-5 font-titulares text-2xl font-semibold tracking-tight text-tinta">Comprueba dónde está</h3>
                    <p class="mt-3 leading-relaxed text-tinta/70">Al mostrar el mapa se cargará contenido de Google Maps, que puede usar cookies de terceros. No se carga nada de Google hasta que pulses el botón.</p>
                    <button type="button" data-mostrar-mapa class="boton-principal mt-5 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full px-6 py-3 font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota" aria-expanded="false">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2-6-2Z"/><path d="M9 4v14M15 6v14"/></svg>
                        Mostrar mapa
                    </button>
                    <p class="mt-3 text-sm leading-relaxed text-tinta/60">Puedes guardar la dirección sin mostrar el mapa.</p>
                </div>
            </div>
            <div data-contenedor-mapa class="hidden aspect-[4/3] min-h-[23rem] w-full bg-crema"></div>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <button type="button" data-usar-ubicacion class="boton-secundario inline-flex min-h-12 items-center justify-center gap-2 rounded-full border-2 border-oliva bg-white px-5 py-3 font-semibold text-oliva-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-oliva disabled:cursor-wait disabled:opacity-60">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/><circle cx="12" cy="12" r="8"/></svg>
                <span data-texto-ubicacion>Usar mi ubicación</span>
            </button>
            <a data-abrir-mapa href="https://www.google.com/maps" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-arena bg-white px-5 py-3 font-semibold text-tinta/80 transition hover:border-terracota/40 hover:text-terracota-oscuro focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracota">
                Abrir en Google Maps
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
            </a>
        </div>

        <p data-estado-mapa class="mt-4 min-h-12 rounded-2xl bg-crema px-4 py-3 text-sm leading-relaxed font-medium text-tinta/75" role="status" aria-live="polite">El mapa está preparado, pero todavía no se ha cargado ningún contenido de Google.</p>
        <p class="mt-3 flex gap-2 text-sm leading-relaxed text-tinta/65">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-oliva" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.4 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
            <span>Tu ubicación solo se pide si pulsas «Usar mi ubicación», se usa en tu navegador para centrar el mapa y tratar de rellenar los campos mediante OpenStreetMap, y ArteLocal no la guarda.</span>
        </p>
        <noscript>
            <p class="mt-3 rounded-2xl bg-terracota-suave px-4 py-3 text-sm leading-relaxed font-medium text-terracota-oscuro">Sin JavaScript el mapa y la ubicación no están disponibles, pero puedes completar y guardar la dirección igualmente.</p>
        </noscript>

        <div class="mt-6 rounded-3xl border border-oliva/20 bg-oliva-suave/50 p-5">
            <h3 class="font-titulares text-xl font-semibold tracking-tight text-tinta">Para que llegue sin vueltas</h3>
            <ul class="mt-3 space-y-2.5 text-sm leading-relaxed text-tinta/75">
                <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span><span>Revisa que el pin caiga en tu calle y no en una paralela.</span></li>
                <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span><span>Añade piso y puerta si el repartidor tiene que subir.</span></li>
                <li class="flex gap-2.5"><span class="font-bold text-oliva" aria-hidden="true">✓</span><span>Comprueba el código postal: un dígito cambiado manda el paquete a otro barrio.</span></li>
            </ul>
        </div>
    </div>
</aside>
