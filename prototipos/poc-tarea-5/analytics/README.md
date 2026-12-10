# Prueba de concepto de Google Analytics — ArteLocal

Tienda de demostración con GA4. Los eventos se ven en segundos en DebugView y en Tiempo real.

## Qué necesitas

- Una cuenta de Google (vale tu Gmail).
- PHP instalado, o la extensión Live Server de VS Code, para servir la página en local.

## Pasos

1. Entra en https://analytics.google.com y crea una cuenta y una propiedad GA4 llamada `ArteLocal`.
2. En **Administrador → Recogida de datos → Flujos de datos**, crea un flujo web con la URL `http://localhost:8001` y copia el **ID de medición** (`G-...`).
3. En `tienda.html`, sustituye las dos apariciones de `G-TU_ID_DE_MEDICION` por tu ID de medición.
4. Sirve la página: `php -S localhost:8001` en esta carpeta, y abre http://localhost:8001/tienda.html.
5. En GA4, abre **Informes → DebugView**. Pulsa los botones de la tienda y verás llegar los eventos `view_item`, `add_to_cart`, `begin_checkout` y `purchase` en directo.
6. Abre **Informes → Tiempo real** y verás tu visita y los eventos de los últimos 30 minutos.

## Capturas para la Tarea 5

- DebugView con los eventos llegando en directo.
- Informe de Tiempo real con tu visita.
- **Administrador → Flujos de datos**, con el ID de medición y la URL del flujo.
- **Informes → Adquisición**, con el origen de la sesión.
- **Informes → Interacción → Páginas y pantallas**, con las páginas vistas.

## Nota

Los informes estándar de GA4 tardan entre 24 y 48 horas en mostrar los datos. DebugView y Tiempo real son inmediatos, por eso son los que se usan en esta prueba.
