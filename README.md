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
| Backend y API REST | Laravel 13 (PHP 8.3+) | Framework maduro, Eloquent, migraciones y ecosistema de pagos |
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

> Esqueleto creado. Los pasos siguientes (migraciones de la tienda, autenticación, catálogo) se irán añadiendo.

```bash
git clone https://github.com/JaviGT97/artelocal.git
cd artelocal
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Requisitos: PHP 8.3+, Composer, Node.js 20.19+ o 22.12+ y MySQL 8 (o Docker con Laravel Sail).

Para el frontend, en otra terminal:

```bash
npm install
npm run dev
```

## Estructura del proyecto

El esqueleto es el estándar de Laravel 13. Cada pieza tiene un trabajo y solo uno:

| Ruta | Qué es | Por qué existe |
| --- | --- | --- |
| `artisan` | El programa de consola de Laravel | Ejecuta comandos: arrancar el servidor, crear migraciones, limpiar la caché |
| `bootstrap/app.php` | El arranque de la aplicación | Une rutas, middleware y errores en un solo punto de entrada |
| `bootstrap/providers.php` | La lista de proveedores de servicios | Dice qué servicios carga Laravel al arrancar |
| `app/` | El código propio de ArteLocal | Modelos, controladores y proveedores. Aquí vive la lógica de la tienda |
| `app/Models/` | Los modelos Eloquent | Cada modelo es una tabla: `User` es la tabla `users` |
| `app/Http/Controllers/` | Los controladores | Reciben la petición, piden datos al modelo y devuelven la respuesta |
| `app/Providers/` | Los proveedores de servicios | Preparan servicios propios al arrancar la aplicación |
| `config/` | La configuración | Un archivo por tema (base de datos, correo, colas, sesiones). Lee los valores de `.env` |
| `database/migrations/` | Las migraciones | Crean y cambian las tablas de forma versionada, sin tocar la base de datos a mano |
| `database/factories/` | Las factorías | Generan datos de prueba para el desarrollo y los tests |
| `database/seeders/` | Los seeders | Rellenan la base de datos con datos iniciales |
| `public/` | La única carpeta visible desde internet | `index.php` es la puerta de entrada; aquí van las imágenes y los archivos públicos |
| `resources/views/` | Las plantillas Blade | Las vistas que ve el navegador, con extensión `.blade.php` |
| `resources/js/` | El JavaScript del frontend | `app.js` arranca Vue 3 y `bootstrap.js` prepara Axios |
| `resources/css/` | Los estilos | `app.css` carga Tailwind v4 y lo configura |
| `routes/web.php` | Las rutas web | Las direcciones que devuelven páginas (Blade + Vue) |
| `routes/api.php` | Las rutas de la API | Las direcciones que devuelven JSON para Vue; protegidas con Sanctum |
| `routes/console.php` | Los comandos propios | Comandos de consola definidos para el proyecto |
| `storage/` | Los archivos generados | Caché, sesiones, logs y archivos subidos. No se sube a Git |
| `tests/` | Los tests | `Feature` prueba la aplicación entera; `Unit` prueba piezas sueltas |
| `composer.json` | Las dependencias PHP | Dice qué paquetes necesita el backend y cómo instalarlos |
| `package.json` | Las dependencias JavaScript | Dice qué paquetes necesita el frontend (Vue, Tailwind, Vite) |
| `vite.config.js` | La configuración de Vite | Compila el CSS y el JS, y une Laravel con Vue |
| `.env.example` | La plantilla de configuración | Se copia a `.env` y se rellena con los datos locales; nunca lleva claves reales |
| `phpunit.xml` | La configuración de los tests | Dice a PHPUnit dónde están los tests y con qué base de datos de pruebas |

Decisiones de este esqueleto:

- **Laravel 13 con PHP 8.3+**: la única versión con soporte completo vigente (correcciones de seguridad hasta marzo de 2028). La migración desde Laravel 11 está justificada en `docs/migracion-laravel-13.md`.
- **Idioma `es` y zona horaria `Europe/Madrid`** en `config/app.php`: los mensajes y las fechas salen en español y en hora peninsular.
- **MySQL como base de datos por defecto** (`config/database.php` y `.env.example`): es la base de datos elegida para la tienda.
- **Sanctum para la API** (`config/auth.php` y `routes/api.php`): la SPA de Vue se autentica con tokens, sin sesiones en el servidor.
- **Stripe solo con variables de entorno** (`config/services.php`): las claves nunca van en el código ni en Git; se ponen en `.env`.
- **Vue 3 + Tailwind v4 con Vite 8**: el frontend vive en `resources/js` y `resources/css`, y se compila con `npm run dev` o `npm run build`.
- **Sin `vendor/` ni `node_modules/` en Git**: son dependencias que se instalan con `composer install` y `npm install`; el `.gitignore` ya las excluye.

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
