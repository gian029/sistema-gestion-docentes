# AGENTS.md

## Inicio rápido

```bash
composer setup    # Instala dependencias, genera la clave, migra y compila el frontend
composer dev      # Levanta servidor, colas, logs y Vite a la vez
```

## Comandos

| Tarea | Comando |
|------|---------|
| Setup | `composer setup` |
| Servidor de desarrollo | `composer dev` |
| Pruebas | `composer test` o `php artisan test` |
| Una sola prueba | `php artisan test --filter=TestName` |
| Linter (PHP) | `./vendor/bin/pint` |
| Compilar frontend | `npm run build` |

## Tecnologías

- **Backend:** Laravel 12.70.1, PHP 8.3.36
- **Autenticación:** Laravel Breeze (Blade + Alpine)
- **Frontend:** Bootstrap 5.3.8 (principal, servido localmente desde `public/vendor/bootstrap`), JavaScript nativo con `fetch`, AlertifyJS (local), Font Awesome 6 (local) y FullCalendar 6 (local)
- **CSS secundario:** Tailwind CSS + Alpine.js (solo en las vistas de autenticación y de Breeze; no reemplazar Bootstrap)
- **Pruebas:** Pest PHP (no PHPUnit)
- **Base de datos:** MariaDB (driver mysql)

> jQuery, Select2, SweetAlert2 y PaginationJS **no se usan**. Estuvieron en `package.json`: jQuery y Select2 se retiraron en `caa7a1d`, y SweetAlert2 y PaginationJS en `d26c0e0`. Los datos dinámicos se cargan con `fetch` nativo; Bootstrap, AlertifyJS, FullCalendar y Font Awesome se sirven localmente desde `public/vendor`; Tailwind solo en las vistas de autenticación e invitado.

## Arquitectura

- `app/Http/Controllers/`: controladores (Auth/ y ProfileController).
- `app/Models/`: modelos Eloquent (22; el modelo de autenticación es `Acceso`, tabla `acceso`, PK `codAcceso`).
- `routes/web.php`: rutas web.
- `resources/views/`: plantillas Blade (auth/, components/, layouts/ y profile/).
- `database/migrations/`: migraciones (users, cache y jobs).

## Convenciones

- **Estilo de código:** Laravel Pint (`./vendor/bin/pint`).
- **Pruebas:** Pest PHP con el trait `RefreshDatabase`.
- **Frontend:** entradas de Vite: `resources/css/app.css`, `resources/css/custom.css` y `resources/js/app.js`.
- **Base de datos:** MariaDB con el driver mysql; las migraciones van en `database/migrations/`.

## Comunicación con el usuario

- Toda respuesta se escribe en español y se revisa antes de enviarla, sin errores de ortografía ni de escritura.
- Cuando se use un término técnico (una palabra en inglés, una sigla o jerga), se explica su significado entre paréntesis, en lenguaje simple, la primera vez que aparezca en la conversación.
- El estilo de escritura se parece al del autor del proyecto: frases cortas, directas y sin adornos innecesarios.

## Advertencias

- Las pruebas corren sobre una base MariaDB dedicada, `db_entrenamiento_test` (ver `phpunit.xml`). Hay que crearla antes de correr la suite. `RefreshDatabase` hace `migrate:fresh`, así que nunca hay que apuntar las pruebas a `db_entrenamiento`.
- `composer test` limpia la caché de configuración antes de correr las pruebas.
- El frontend incluye Tailwind CSS y Bootstrap 5. Bootstrap es el framework de estilos principal del proyecto de entrenamiento.
- El desarrollo sigue las 6 fases de la guía de entrenamiento.

## Restricciones

- No cambiar versiones, dependencias, `.env` ni configuración importante.
- No hacer commits ni `git push` automáticamente.
- No incluir contraseñas, claves de API, tokens ni otros secretos en `AGENTS.md`.

## Definición de terminado

Todo cambio de código se da por terminado **solo** cuando cumple los cuatro puntos:

- **a) Prueba:** incluye al menos un test Pest que lo cubra. Para errores y fallos de seguridad, un **test de regresión** que falle sin el arreglo.
- **b) Suite completa:** pasa `php artisan test` entera y se reporta el resultado (passed / failed).
- **c) CHANGELOG.md:** se anota la entrada con la **fecha**, **qué cambió** y **qué hallazgo de `_contexto/AUDITORIA_PROYECTO.md` cierra** (por el título del hallazgo, no por número).
- **d) CONTEXTO_PROYECTO.md:** se actualiza **solo** si el cambio es estructural.

**Revisión de calidad delegada:** antes de dar por terminado un cambio de código, el agente principal le pide al subagente `revisor-qa` (`.opencode/agents/revisor-qa.md`) que revise lo hecho, corra la suite y dé su veredicto. Ese veredicto (APROBADO o CAMBIOS NECESARIOS) se presenta junto con el resultado de las pruebas; si es CAMBIOS NECESARIOS, el agente principal corrige los hallazgos y pide una nueva revisión antes de cerrar.

En `_contexto/AUDITORIA_PROYECTO.md` no se reescribe lo original; solo se agregan notas fechadas al final como «Actualización».
