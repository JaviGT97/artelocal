# Prueba de concepto de Stripe — ArteLocal

Checkout de Stripe en modo de pruebas. No se mueve dinero real.

## Qué necesitas

- PHP 8 y Composer instalados. Compruébalo con `php -v` y `composer -v`.
- Una cuenta gratuita de Stripe (solo correo y contraseña). El modo de pruebas no pide banco ni empresa.

## Pasos

1. Crea la cuenta en https://dashboard.stripe.com/register y entra al panel.
2. Arriba a la derecha, activa **Modo de pruebas**.
3. Ve a **Desarrolladores → Claves de API** y copia la clave publicable (`pk_test_...`) y la secreta (`sk_test_...`).
4. En esta carpeta, ejecuta `composer install`.
5. Copia `claves.ejemplo.php` como `claves.php` y pega tus dos claves. El archivo `claves.php` no se sube a Git.
6. Arranca el servidor: `php -S localhost:8000`.
7. Abre http://localhost:8000, pulsa **Comprar con Stripe** y paga con la tarjeta de prueba `4242 4242 4242 4242`, cualquier fecha futura y cualquier CVC.
8. Vuelve al panel de Stripe, en **Pagos**, y verás el pago de 25,00 € con estado `Pagado`.

## Otras tarjetas de prueba

- `4000 0025 0000 3155`: pide autenticación reforzada (3-D Secure).
- `4000 0000 0000 9995`: pago rechazado por fondos insuficientes.

## Webhook (opcional, para el registro de pedidos)

1. Instala la CLI de Stripe y ejecuta `stripe login`.
2. Ejecuta `stripe listen --forward-to localhost:8000/webhook.php`.
3. Copia el secreto del webhook (`whsec_...`) que muestra la terminal y pégalo en `claves.php`.
4. Cada compra completada se añade a `pedidos.log`.

## Capturas para la Tarea 5

- Panel **Pagos** con el pago de 25,00 € en estado Pagado.
- Detalle del pago, con el identificador de la sesión y el correo.
- **Clientes**, con el cliente creado por la compra.
- La pantalla de Checkout de Stripe durante la compra.
- Si usas el webhook: la terminal con el evento `checkout.session.completed` y el archivo `pedidos.log`.
