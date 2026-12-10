# Prototipo de la Tarea 5: Stripe y Google Analytics

Prueba de concepto hecha en casa, en modo de pruebas, para la Tarea 5 del Proyecto Intermodular. No es el código final de ArteLocal: es el prototipo con el que se comprobó que el flujo de pago y la analítica funcionan antes de implementarlos en Laravel.

## Qué hay aquí

- `stripe/`: Checkout de Stripe en PHP plano. Tienda de demostración (camiseta ArteLocal, 25,00 €), creación de la sesión de Checkout, página de confirmación y webhook que registra los pedidos en `pedidos.log`.
- `analytics/`: tienda de demostración con Google Analytics 4 (eventos `view_item`, `add_to_cart`, `begin_checkout` y `purchase`).
- `guia-poc-en-casa.md`: guía paso a paso para repetir la prueba en casa y lista de capturas C1–C9.

## Qué se reutiliza en el proyecto final

- **El flujo de pago**: crear sesión de Checkout → pagar → webhook `checkout.session.completed` → registrar el pedido. En el proyecto final irá en un controlador de Laravel en vez de en PHP plano, pero el flujo y las comprobaciones son los mismos.
- **La regla de oro**: la aplicación nunca toca la tarjeta del cliente. Stripe se encarga del cobro, de 3-D Secure y de los reembolsos.
- **El plan de medición de GA4**: los mismos eventos y el `purchase` solo cuando el webhook confirma el pago, con `transaction_id` igual al identificador de la sesión de Stripe, para que GA4 y Stripe cuadren.
- **Las cuentas**: la cuenta de Stripe en modo de pruebas y la propiedad GA4 creadas para esta prueba son las que usará el proyecto.

## Qué no se reutiliza tal cual

- El código PHP plano: el proyecto final es Laravel (API) + Vue 3. Este prototipo sirve como referencia, no como código a copiar y pegar.
- La tienda de demostración `tienda.html`: es solo para ver los eventos en GA4.
