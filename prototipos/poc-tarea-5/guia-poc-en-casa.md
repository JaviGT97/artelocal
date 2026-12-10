# Guía: hacer la prueba de concepto de la Tarea 5 en casa

Objetivo: que la Tarea 5 documente una prueba hecha por ti, en tu casa, con tus cuentas, y no figuras reconstruidas. Tiempo estimado: unos 45 minutos.

## Antes de empezar

- PHP 8 y Composer instalados en tu PC. Compruébalo con `php -v` y `composer -v`. Si no los tienes, instala PHP desde https://www.php.net y Composer desde https://getcomposer.org.
- Una cuenta gratuita de Stripe: https://dashboard.stripe.com/register (solo correo y contraseña; el modo de pruebas no pide banco ni empresa).
- Tu cuenta de Google para GA4.

## Parte 1: Stripe (unos 25 minutos)

1. Entra al panel de Stripe y activa el **Modo de pruebas** arriba a la derecha.
2. En **Desarrolladores → Claves de API**, copia la clave publicable (`pk_test_...`) y la secreta (`sk_test_...`).
3. En la carpeta `stripe/`, ejecuta `composer install`.
4. Copia `claves.ejemplo.php` como `claves.php` y pega tus dos claves.
5. Arranca el servidor: `php -S localhost:8000`.
6. Abre http://localhost:8000, pulsa **Comprar con Stripe** y paga con `4242 4242 4242 4242`, cualquier fecha futura y cualquier CVC.
7. En el panel de Stripe, **Pagos**, verás el pago de 25,00 € en estado Pagado.
8. Repite la compra con `4000 0025 0000 3155` para ver la autenticación reforzada, y con `4000 0000 0000 9995` para ver un pago rechazado.
9. Opcional: webhook con la CLI de Stripe (`stripe listen --forward-to localhost:8000/webhook.php`) para que cada compra quede en `pedidos.log`.

Capturas que tienes que hacer:

- **C1.** La pantalla de Checkout de Stripe durante la compra.
- **C2.** Panel **Pagos** con el pago de 25,00 € en estado Pagado.
- **C3.** Detalle del pago, con el identificador de la sesión y el correo.
- **C4.** Panel **Clientes**, con el cliente creado por la compra.
- **C5.** Si usas el webhook: la terminal con el evento `checkout.session.completed` y el archivo `pedidos.log`.

## Parte 2: Google Analytics (unos 20 minutos)

1. En https://analytics.google.com, crea una propiedad GA4 llamada `ArteLocal`.
2. En **Administrador → Recogida de datos → Flujos de datos**, crea un flujo web con `http://localhost:8001` y copia el ID de medición (`G-...`).
3. En `analytics/tienda.html`, sustituye `G-TU_ID_DE_MEDICION` por tu ID.
4. Pega el mismo ID en `stripe/claves.php`, en `medicion_ga`, para que la página de confirmación del pago envíe el evento de compra a GA4.
5. Sirve la tienda: `php -S localhost:8001` en la carpeta `analytics/` y abre http://localhost:8001/tienda.html.
6. En GA4, abre **Informes → DebugView** y pulsa los botones de la tienda: verás llegar los eventos en directo.
7. Haz una compra completa en la prueba de Stripe y comprueba en DebugView que llega el evento `purchase` con el identificador de la sesión de Stripe.

Capturas que tienes que hacer:

- **C6.** DebugView con los eventos llegando en directo.
- **C7.** Informe de **Tiempo real** con tu visita.
- **C8.** **Administrador → Flujos de datos**, con el ID de medición.
- **C9.** **Informes → Adquisición**, con el origen de la sesión.

## Después

Pásame las capturas C1 a C9 y las pongo en el PDF de la Tarea 5 en el lugar de las figuras actuales, con su pie explicando cada una. El texto del PDF ya describe la prueba tal como la has hecho, así que solo habrá que sustituir las figuras.
