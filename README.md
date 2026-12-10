# ArteLocal

**Tienda online para artesanos y comercio de proximidad.**

ArteLocal es una plataforma donde cada artesano o pequeño comercio puede crear su propia tienda online sin saber programar, y vender sus productos directamente a sus clientes sin depender de grandes marketplaces.

> Proyecto Intermodular del Ciclo Formativo de Grado Superior en Desarrollo de Aplicaciones Web (DAW), I.E.S. San Sebastián (Huelva).
> Estado: **en desarrollo**.

---

## El problema

Un artesano que hace cerámica, joyas, jabones o textiles suele vender solo en ferias y mercados, o a través de plataformas grandes donde:

- paga comisiones altas y pierde el contacto con sus clientes,
- su tienda se pierde entre miles de vendedores,
- no puede personalizar nada ni construir su propia marca.

Montar una tienda propia, por otro lado, exige conocimientos técnicos o pagar a alguien para que la haga y la mantenga.

## La solución

ArteLocal da a cada artesano su propia tienda dentro de la plataforma:

- catálogo con fotos, categorías y stock,
- carrito y pago seguro con tarjeta (Stripe),
- panel de administración para gestionar productos y pedidos,
- su propia dirección (subdominio o dominio propio en los planes de pago).

El cliente compra en una tienda cercana y artesana, y el artesano mantiene el control de su negocio.

---

## Funcionalidades

### Para el cliente

- Registro con verificación de correo, inicio de sesión y recuperación de contraseña.
- Catálogo con categorías, búsqueda, filtros y ordenación.
- Ficha de producto con imágenes y stock.
- Carrito, cálculo de IVA y gastos de envío, y resumen antes de pagar.
- Pago con tarjeta a través de Stripe (la tienda nunca ve ni guarda la tarjeta).
- Historial de pedidos y confirmación por correo.

### Para el artesano y el administrador

- Alta y gestión de productos y categorías.
- Gestión de pedidos con estados: pendiente, pagado, enviado, entregado y cancelado.
- Gestión de usuarios y estadísticas básicas de ventas.

### Fuera del alcance (por ahora)

- No hay mensajería entre cliente y artesano.
- No hay envíos internacionales ni cálculo automático de envío por transportista.
- No hay app móvil nativa: la web es responsive.

---

## Stack tecnológico

| Capa | Tecnología | Por qué |
| --- | --- | --- |
| Backend y API REST | Laravel 11 (PHP 8) | Framework maduro, Eloquent, migraciones y ecosistema de pagos |
| Autenticación | Laravel Sanctum | Tokens para la API, sin sesiones en el servidor |
| Base de datos | MySQL 8 | Relacional, conocido y suficiente para el modelo de la tienda |
| Frontend | Vue 3 + Vite + Tailwind CSS | Componentes reactivos y desarrollo rápido |
| Pagos | Stripe (Checkout + webhooks) | PCI DSS delegado, 3-D Secure y reembolsos |
| Analítica | Google Analytics 4 | Medición de visitas, origen y compras |
| Entorno local | Docker / Laravel Sail | Mismo entorno para todo el equipo |
| Control de versiones | Git + GitHub | Ramas, PR y acciones automáticas |
| Despliegue | VPS con Nginx, PHP-FPM y HTTPS | Control total y coste bajo |

Decisiones detalladas, diagramas y estimación de costes en la documentación del proyecto (`docs/`).

## Arquitectura

```text
Navegador ──► Vue 3 (SPA) ──► API REST Laravel ──► MySQL
                                   │  ├─► Stripe (Checkout + webhooks)
                                   │  └─► Correo (confirmaciones y avisos)
                                   └─► Google Analytics 4 (eventos de compra)
```

Todo corre en un VPS con Docker: contenedor de aplicación (Nginx + PHP-FPM), contenedor de MySQL y colas para los correos.

## Modelo de datos

Entidades principales: `users`, `addresses`, `categories`, `products`, `product_images`, `carts`, `cart_items`, `orders`, `order_items`, `payments`, `reviews` y `consents`.

Reglas clave:

- Un usuario tiene varias direcciones y varios pedidos.
- Un pedido tiene varias líneas y un único pago.
- El precio se copia en la línea del pedido, para que un cambio de precio no altere pedidos anteriores.

## Instalación local

> En construcción: los pasos se irán completando a medida que se cree el código.

```bash
git clone https://github.com/JaviGT97/artelocal.git
cd artelocal
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Requisitos: PHP 8.2+, Composer, Node.js 20+ y MySQL 8 (o Docker con Laravel Sail).

## Hoja de ruta

1. **Base**: esqueleto Laravel + Vue, autenticación y modelo de datos.
2. **Catálogo**: productos, categorías, búsqueda y filtros.
3. **Compra**: carrito, checkout con Stripe y webhooks.
4. **Administración**: panel de productos, pedidos y usuarios.
5. **Lanzamiento**: despliegue en VPS, analítica y plan de captación de artesanos.

Metodología: Kanban con sprints ligeros de dos semanas y entregas pequeñas y demostrables.

## Monetización

Modelo freemium + comisión por venta:

| Plan | Precio | Productos | Comisión |
| --- | --- | --- | --- |
| Semilla | 0 €/mes | 10 | 5 % |
| Taller | 12 €/mes | 100 | 3 % |
| Cooperativa | 29 €/mes | Ilimitados | 1,5 % |

Pago anual con dos meses gratis y 14 días de prueba del plan Taller sin tarjeta.

## Licencias

- **Código fuente**: MIT (ver `LICENSE`).
- **Documentación y manuales**: CC BY 4.0.
- **Imágenes y vídeos propios**: CC BY-SA 4.0.
- **Fotos reales de productos y logotipo**: todos los derechos reservados.

## Autor

**Javier Garrido Terrón** — Estudiante de DAW (I.E.S. San Sebastián, Huelva) y desarrollador web freelance.

- Portfolio: https://javigt97.github.io/portfolio/
- LinkedIn: https://www.linkedin.com/in/javier-garrido-terron
- Contacto: garridoterronjavier@gmail.com
