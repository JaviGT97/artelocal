# Migración a Laravel 13: por qué y qué cambia

Documento de justificación de la actualización del esqueleto de ArteLocal de Laravel 11 a Laravel 13. Escrito el 11 de diciembre de 2026.

## Resumen

ArteLocal se creó sobre Laravel 11. Esa versión ya no recibe correcciones, ni siquiera de seguridad, así que el proyecto se ha actualizado a **Laravel 13**, que es la única versión con soporte completo vigente. La migración se ha hecho ahora, cuando todavía no hay código de negocio, porque es el momento más barato y seguro de hacerlo: solo cambian las versiones de las dependencias y la configuración del frontend, sin tocar lógica de la tienda.

## Por qué había que migrar

Laravel publica una versión mayor al año y cada una recibe **18 meses de correcciones de errores y 2 años de correcciones de seguridad**. Pasado ese plazo, la versión queda fuera de soporte: si aparece un fallo de seguridad, ya no se corrige.

| Versión | Lanzamiento | Correcciones de errores hasta | Correcciones de seguridad hasta |
| --- | --- | --- | --- |
| Laravel 11 | 12 mar 2024 | 3 sep 2025 | 12 mar 2026 |
| Laravel 12 | 24 feb 2025 | 13 ago 2026 | 24 feb 2027 |
| Laravel 13 | 17 mar 2026 | Tercer trimestre de 2027 | 17 mar 2028 |

A diciembre de 2026, Laravel 11 lleva nueve meses fuera de soporte. Construir el proyecto final de DAW sobre una versión sin parches de seguridad sería difícil de defender: el proyecto maneja usuarios, pedidos y pagos, y la propia documentación del proyecto (normativa, RGPD, seguridad) exige trabajar con software mantenido.

## Por qué Laravel 13 y no Laravel 12

Laravel 12 también está de salida: ya solo recibe correcciones de seguridad y le quedan unos dos meses, hasta el 24 de febrero de 2027. Migrar a la 12 obligaría a repetir la migración a la 13 en mitad del proyecto, justo cuando haya código de negocio y el cambio sea más arriesgado.

Laravel 13, en cambio, tiene soporte completo: errores hasta el tercer trimestre de 2027 y seguridad hasta el 17 de marzo de 2028. Cubre todo el curso y el primer año de vida del proyecto sin tocar la versión del framework.

## Qué cambia

- **PHP 8.3 como mínimo** (antes 8.2). Laravel 13 requiere PHP 8.3–8.5. Es el único requisito nuevo del entorno.
- **`laravel/framework` ^13.0** y dependencias compatibles: `laravel/tinker` ^3.0, `nunomaduro/collision` ^8.6, `laravel/pint` ^1.27 y `phpunit/phpunit` ^12.5.12.
- **Sanctum sigue en ^4.0**: la versión 4.5 de Sanctum ya soporta Laravel 13, así que la autenticación de la API no cambia.
- **Frontend en las versiones del esqueleto oficial de Laravel 13**: Vite 8, `laravel-vite-plugin` 3, Vue 3.5 con `@vitejs/plugin-vue` 6 y **Tailwind CSS v4**.
- **Tailwind v4 se configura en el CSS**, no en un archivo JavaScript: desaparecen `tailwind.config.js` y `postcss.config.js`, y `resources/css/app.css` pasa a cargar Tailwind con `@import 'tailwindcss'`. El plugin `@tailwindcss/forms` se ha retirado por ahora porque todavía no hay formularios; se añadirá cuando se construya la interfaz.
- **Node.js 20.19+ o 22.12+** para Vite 8 (antes bastaba Node 20).

## Qué no cambia

- El idioma `es` y la zona horaria `Europe/Madrid`.
- MySQL como base de datos por defecto.
- Sanctum para la API y las rutas `routes/api.php`.
- Stripe solo con variables de entorno vacías en `.env.example` y `config/services.php`. Sin claves reales en el repositorio.
- La estructura de carpetas y la base Vue 3 + Tailwind.
- **El prototipo de la Tarea 5 (`prototipos/poc-tarea-5/`) queda intacto**: no se ha tocado ningún archivo de ese directorio en esta migración. Se ha verificado comparando el contenido del directorio antes y después.

## Estado de la comprobación de arranque

Con honestidad: **el arranque todavía no está verificado**. Esta migración se preparó en un entorno sin PHP ni Composer, así que no se pudo ejecutar `composer install` ni arrancar la aplicación. Las versiones elegidas son las del esqueleto oficial de Laravel 13 y de paquetes que declaran soporte para Laravel 13, pero eso no sustituye a la comprobación real.

La comprobación queda pendiente en el equipo de desarrollo, con **PHP 8.3 o superior**:

```bash
php -v
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Y para el frontend, en otra terminal:

```bash
node -v
npm install
npm run dev
```

Hasta que estos comandos funcionen en el equipo de desarrollo, no se afirma que la aplicación arranca. Cuando se haga la primera instalación, se generarán `composer.lock` y `package-lock.json`; conviene subirlos al repositorio en ese momento para que las versiones exactas queden fijadas.

## Cómo defenderlo ante el comité

- «Empezamos en Laravel 11 porque era la versión de la documentación inicial, pero al revisar el soporte vimos que quedó fuera de parches en marzo de 2026. Como todavía no había código de negocio, migramos a Laravel 13, la única versión con soporte completo, con seguridad hasta marzo de 2028.»
- «No elegimos Laravel 12 porque solo le quedan dos meses de parches de seguridad: habría que migrar otra vez en mitad del proyecto.»
- «El coste de migrar ahora es mínimo: suben las versiones de las dependencias, PHP pasa a 8.3 como mínimo y Tailwind se actualiza a la v4, que se configura en el CSS. La lógica de la tienda no existía aún, así que no se ha roto nada.»
- «El prototipo de Stripe y GA4 de la Tarea 5 no se ha tocado: sigue en `prototipos/` tal cual se hizo.»
