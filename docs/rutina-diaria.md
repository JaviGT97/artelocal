# Rutina diaria de arranque

ArteLocal se sirve con Herd en http://artelocal.test. Entorno verificado el 11 de diciembre de 2026: Laravel 13.46, PHP 8.5.13 y SQLite en local (MySQL queda para producción).

## Arranque, paso a paso

1. **Herd en marcha.** Suele estar corriendo en segundo plano, en la bandeja del sistema junto al reloj de Windows. Si no está, ábrelo. Con Herd abierto, el backend ya queda servido: no hace falta ningún comando para eso.
2. **Terminal en la carpeta del proyecto y compilador del frontend:**

   ```bash
   cd C:\Users\javig\Desktop\Artelocal\artelocal
   npm run dev
   ```

   Déjalo corriendo en esa terminal. Compila Vue y Tailwind y recarga la página sola cuando algo cambia. Sin él aparece el error «Vite manifest not found».
3. **Abre http://artelocal.test en el navegador.** Ahí ves la tienda tal como va quedando.
4. **Trae los avances construidos en el repo** con `git pull` y recarga la página. Si el avance incluye cambios en la base de datos o paquetes nuevos, ejecuta lo que se te indique: `php artisan migrate`, `composer install` o `npm install`.

## Cómo terminar el día

Pulsa **Ctrl+C** en la terminal donde corre `npm run dev`. Herd puede quedarse abierto, no gasta casi nada.

## Problemas típicos

| Problema | Causa y arreglo |
| --- | --- |
| Error «Vite manifest not found» | Falta arrancar `npm run dev` en la carpeta del proyecto. |
| La página no carga | Herd está cerrado. Ábrelo y recarga. |
| Avisos `Deprecated` en la página o la terminal | Avisa para limpiarlos en el repo; no bloquean nada. |
| Error de conexión a MySQL | El `.env` local debe estar en SQLite (`DB_CONNECTION=sqlite`). MySQL es para producción, no para tu PC. |

## Nota sobre las versiones exactas

Los archivos `composer.lock` y `package-lock.json` fijan las versiones exactas de los paquetes. Si cambian en el repo, tras el `git pull` ejecuta `composer install` y/o `npm install` para instalar esas versiones en tu PC.
